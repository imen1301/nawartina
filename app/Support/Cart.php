<?php
namespace App\Support;
use App\Models\{Coupon, Product, Setting, ShippingRate, User};
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class Cart {
    /** @return array<string,int> clé "produit:variante" => quantité */
    public static function raw(): array { return (array) session('cart', []); }

    public static function key(int $productId, int $variantId = 0): string { return $productId . ':' . $variantId; }

    public static function save(array $raw): void {
        session(['cart' => $raw]);
        if (Auth::check()) Auth::user()->forceFill(['cart' => $raw])->saveQuietly();
    }

    public static function clear(): void { self::save([]); session()->forget('coupon'); }

    public static function count(): int { return (int) array_sum(self::raw()); }

    public static function add(Product $product, ?int $variantId, int $qty): void {
        $raw = self::raw();
        $k = self::key($product->id, (int) $variantId);
        $raw[$k] = ($raw[$k] ?? 0) + max(1, $qty);
        self::save($raw);
    }

    public static function setQty(string $key, int $qty): void {
        $raw = self::raw();
        if (isset($raw[$key])) { $raw[$key] = max(1, $qty); self::save($raw); }
    }

    public static function remove(string $key): void {
        $raw = self::raw(); unset($raw[$key]); self::save($raw);
    }

    /** À la connexion : fusionne le panier enregistré du compte avec celui de la session. */
    public static function mergeOnLogin(User $user): void {
        $merged = self::raw();
        foreach ((array) $user->cart as $k => $q) $merged[$k] = max($merged[$k] ?? 0, (int) $q);
        self::save($merged);
    }

    public static function lines(): Collection {
        $raw = self::raw();
        if (!$raw) return collect();
        $ids = collect(array_keys($raw))->map(fn ($k) => (int) explode(':', $k)[0])->unique()->all();
        $products = Product::with('variants')->whereIn('id', $ids)->get()->keyBy('id');
        $out = collect();
        foreach ($raw as $key => $qty) {
            [$pid, $vid] = array_map('intval', array_pad(explode(':', $key), 2, 0));
            $p = $products[$pid] ?? null;
            if (!$p) continue;
            $v = null;
            if ($p->variants->isNotEmpty()) {
                $v = $p->variants->firstWhere('id', $vid);
                if (!$v) continue;
            }
            $max = (int) ($v ? $v->stock : $p->stock);
            $qty = max(1, (int) $qty);
            $out->push([
                'key' => $key, 'product' => $p, 'variant' => $v, 'qty' => $qty,
                'unit' => (float) $p->price, 'total' => round($p->price * $qty, 2),
                'max' => $max, 'ok' => $max >= $qty,
                'label' => $v ? trim(($v->size ? 'Taille ' . $v->size : '') . ($v->size && $v->color ? ' · ' : '') . ($v->color ?: '')) : '',
            ]);
        }
        return $out;
    }

    public static function coupon(float $subtotal): ?Coupon {
        $code = session('coupon');
        if (!$code) return null;
        $c = Coupon::where('code', $code)->first();
        if (!$c || !$c->isValid($subtotal)) { session()->forget('coupon'); return null; }
        return $c;
    }

    public static function totals(?string $governorate = null): array {
        $lines = self::lines();
        $subtotal = round((float) $lines->sum('total'), 2);
        $coupon = self::coupon($subtotal);
        $discount = $coupon ? $coupon->discountFor($subtotal) : 0.0;
        $net = round($subtotal - $discount, 2);
        $threshold = (float) (Setting::content()['free_shipping_threshold'] ?? 0);
        $free = $threshold > 0 && $net >= $threshold;
        $shipping = $lines->isEmpty() || $free ? 0.0 : ShippingRate::feeFor($governorate);
        return [
            'lines' => $lines, 'subtotal' => $subtotal, 'coupon' => $coupon, 'discount' => $discount,
            'shipping' => $shipping, 'free' => $free, 'threshold' => $threshold,
            'total' => round($net + $shipping, 2),
        ];
    }
}
