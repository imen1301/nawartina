<?php
namespace App\Http\Controllers;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerOrderController extends Controller {
    public function index(Request $r) {
        return view('my-orders', ['orders' => Order::where('user_id', $r->user()->id)->latest()->paginate(10)]);
    }
    public function show(Request $r, Order $order) {
        abort_unless($order->user_id === $r->user()->id, 404);
        return view('order-detail', ['order' => $order->load('items')]);
    }
    public function cancel(Request $r, Order $order) {
        abort_unless($order->user_id === $r->user()->id, 404);
        if (!$order->canBeCancelledByCustomer()) return back()->with('err', 'Cette commande ne peut plus être annulée. Contactez-nous.');
        DB::transaction(fn () => $order->load('items')->cancel());
        return back()->with('ok', 'Votre commande a été annulée.');
    }

    public function trackForm() { return view('track', ['order' => null]); }
    public function trackLookup(Request $r) {
        $d = $r->validate(['number' => 'required|integer|min:1', 'phone' => 'required|string|max:30']);
        $order = Order::with('items')->find($d['number']);
        if (!$order || Order::normalizePhone($order->phone) !== Order::normalizePhone($d['phone'])) {
            return back()->withInput()->with('err', 'Aucune commande trouvée avec ces informations.');
        }
        return view('track', ['order' => $order]);
    }
}
