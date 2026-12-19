<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{ContactMessage, Order, Product, Subscriber, User};
class DashboardController extends Controller {
    public function index() {
        $low = config('shop.low_stock');
        return view('admin.dashboard', [
            'products' => Product::count(),
            'orders' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'clients' => User::where('role', 'client')->count(),
            'revenue' => Order::where('status', '!=', 'cancelled')->sum('total'),
            'subscribers' => Subscriber::count(),
            'unread' => ContactMessage::whereNull('read_at')->count(),
            'latest' => Order::latest()->take(5)->get(),
            'lowStock' => Product::with('variants')->where('stock', '<=', $low)->orderBy('stock')->limit(8)->get(),
            'low' => $low,
        ]);
    }
}
