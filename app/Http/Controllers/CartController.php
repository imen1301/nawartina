<?php
namespace App\Http\Controllers;
use App\Models\{Coupon, Order, Product, ProductVariant};
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CartController extends Controller {
    public function index() {
        $t = Cart::totals();
        return view('cart', $t + ['rates' => \App\Models\ShippingRate::map()]);
    }

    public function add(Request $r, Product $product) {
        $r->validate(['qty' => 'nullable|integer|min:1|max:50', 'variant_id' => 'nullable|integer']);
        $product->load('variants');
        $variant = null;
        if ($product->variants->isNotEmpty()) {
            $variant = $product->variants->firstWhere('id', (int) $r->variant_id);
            if (!$variant) return back()->with('err', 'Choisissez une taille / une couleur.');
        }
        $stock = $variant ? $variant->stock : $product->stock;
        if ($stock < 1) return back()->with('err', 'Cet article est épuisé.');
        $qty = min(max(1, (int) $r->input('qty', 1)), $stock);
        $key = Cart::key($product->id, $variant?->id ?? 0);
        $already = Cart::raw()[$key] ?? 0;
        if ($already + $qty > $stock) { $qty = max(0, $stock - $already); if ($qty === 0) return back()->with('err', 'Vous avez déjà la quantité maximale disponible dans votre panier.'); }
        Cart::add($product, $variant?->id, $qty);
        return redirect()->route('cart.index')->with('ok', 'Ajouté au panier.');
    }

    public function update(Request $r, string $key) {
        $r->validate(['qty' => 'required|integer|min:1|max:50']);
        Cart::setQty($key, (int) $r->qty);
        return back();
    }

    public function remove(string $key) { Cart::remove($key); return back(); }

    public function applyCoupon(Request $r) {
        $r->validate(['code' => 'required|string|max:40']);
        $subtotal = (float) Cart::lines()->sum('total');
        $c = Coupon::where('code', strtoupper(trim($r->code)))->first();
        if (!$c || !$c->isValid($subtotal)) return back()->with('err', 'Ce code promo est invalide, expiré ou non applicable à votre panier.');
        session(['coupon' => $c->code]);
        return back()->with('ok', 'Code promo appliqué : ' . $c->label);
    }

    public function removeCoupon() { session()->forget('coupon'); return back(); }

    public function checkout(Request $r) {
        $d = $r->validate([
            'name' => 'required|string|max:120',
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\s().-]{6,30}$/'],
            'governorate' => ['required', Rule::in(config('shop.governorates'))],
            'address' => 'required|string|max:255',
        ]);
        $error = null; $order = null;
        DB::transaction(function () use ($d, $r, &$error, &$order) {
            $raw = Cart::raw();
            if (!$raw) { $error = 'Votre panier est vide.'; return; }
            // verrouille les lignes de stock concernées avant de relire le panier
            $pids = collect(array_keys($raw))->map(fn ($k) => (int) explode(':', $k)[0])->unique()->all();
            $vids = collect(array_keys($raw))->map(fn ($k) => (int) (explode(':', $k)[1] ?? 0))->filter()->unique()->all();
            Product::whereIn('id', $pids)->lockForUpdate()->pluck('id');
            if ($vids) ProductVariant::whereIn('id', $vids)->lockForUpdate()->pluck('id');
            if (session('coupon')) Coupon::where('code', session('coupon'))->lockForUpdate()->pluck('id');

            $t = Cart::totals($d['governorate']);
            if ($t['lines']->isEmpty()) { $error = 'Votre panier est vide.'; return; }
            foreach ($t['lines'] as $l) {
                if (!$l['ok']) { $error = 'Stock insuffisant pour « ' . $l['product']->name . ' ». Ajustez la quantité.'; return; }
            }
            $order = Order::create($d + [
                'user_id' => $r->user()?->id, 'subtotal' => $t['subtotal'], 'discount' => $t['discount'],
                'shipping_fee' => $t['shipping'], 'coupon_code' => $t['coupon']?->code, 'total' => $t['total'],
            ]);
            foreach ($t['lines'] as $l) {
                $p = $l['product']; $v = $l['variant'];
                $order->items()->create([
                    'product_id' => $p->id, 'variant_id' => $v?->id, 'name' => $p->name,
                    'size' => $v?->size, 'color' => $v?->color, 'price' => $p->price, 'qty' => $l['qty'],
                ]);
                if ($v) $v->decrement('stock', $l['qty']);
                $p->decrement('stock', $l['qty']);
            }
            if ($t['coupon']) $t['coupon']->increment('used');
        });
        if ($error) return redirect()->route('cart.index')->with('err', $error);
        Cart::clear();
        session(['last_order' => $order->id]);
        return redirect()->route('order.thanks', $order);
    }

    public function thanks(Request $r, Order $order) {
        abort_unless(session('last_order') === $order->id || ($r->user() && $r->user()->id === $order->user_id), 404);
        return view('order-thanks', ['order' => $order->load('items')]);
    }
}
