<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller {
    public function index(Request $r) {
        $q = Order::latest();
        if ($r->filled('status') && in_array($r->status, Order::STATUSES)) $q->where('status', $r->status);
        if ($r->filled('q')) {
            $term = trim($r->q);
            $q->where(fn ($w) => $w->whereRaw('LOWER(name) LIKE ?', ['%' . mb_strtolower($term) . '%'])
                ->orWhere('phone', 'like', '%' . $term . '%')->orWhere('id', is_numeric($term) ? (int) $term : 0));
        }
        return view('admin.orders.index', ['orders' => $q->paginate(20)->withQueryString()]);
    }
    public function show(Order $order) { return view('admin.orders.show', ['order' => $order->load('items')]); }
    public function print(Order $order) { return view('admin.orders.print', ['order' => $order->load('items')]); }

    public function update(Request $r, Order $order) {
        $d = $r->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
            'tracking_number' => 'nullable|string|max:80', 'carrier' => 'nullable|string|max:80',
        ]);
        if ($order->status === 'cancelled' && $d['status'] !== 'cancelled') {
            return back()->with('err', 'Une commande annulée ne peut pas être réactivée (le stock a été remis). Créez une nouvelle commande.');
        }
        DB::transaction(function () use ($order, $d) {
            $order->update(['tracking_number' => $d['tracking_number'] ?? null, 'carrier' => $d['carrier'] ?? null]);
            if ($d['status'] === 'cancelled') $order->load('items')->cancel();
            else $order->update(['status' => $d['status']]);
        });
        return back()->with('ok', 'Commande mise à jour.');
    }
}
