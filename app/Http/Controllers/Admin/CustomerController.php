<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
class CustomerController extends Controller {
    public function index(Request $r) {
        $q = User::where('role', 'client')->withCount('orders')
            ->withSum(['orders as spent' => fn ($o) => $o->where('status', '!=', 'cancelled')], 'total')->latest();
        if ($r->filled('q')) {
            $t = mb_strtolower(trim($r->q));
            $q->where(fn ($w) => $w->whereRaw('LOWER(name) LIKE ?', ["%$t%"])->orWhereRaw('LOWER(email) LIKE ?', ["%$t%"]));
        }
        return view('admin.customers', ['customers' => $q->paginate(20)->withQueryString()]);
    }
}
