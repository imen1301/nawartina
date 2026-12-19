<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class CouponController extends Controller {
    public function index() { return view('admin.coupons', ['coupons' => Coupon::latest()->get()]); }
    public function store(Request $r) {
        $d = $r->validate([
            'code' => ['required', 'alpha_dash', 'max:40', Rule::unique('coupons', 'code')],
            'type' => ['required', Rule::in(['percent', 'fixed'])], 'value' => 'required|numeric|min:0.01|max:100000',
            'min_order' => 'nullable|numeric|min:0', 'max_uses' => 'nullable|integer|min:1', 'expires_at' => 'nullable|date',
        ]);
        if ($d['type'] === 'percent' && $d['value'] > 100) return back()->withInput()->withErrors(['value' => 'Un pourcentage ne peut pas dépasser 100.']);
        Coupon::create(['code' => strtoupper($d['code']), 'type' => $d['type'], 'value' => $d['value'], 'min_order' => $d['min_order'] ?? 0,
            'max_uses' => $d['max_uses'] ?? null, 'expires_at' => $d['expires_at'] ?? null, 'is_active' => true]);
        return back()->with('ok', 'Code promo créé.');
    }
    public function toggle(Coupon $coupon) { $coupon->update(['is_active' => !$coupon->is_active]); return back()->with('ok', 'Code promo mis à jour.'); }
    public function destroy(Coupon $coupon) { $coupon->delete(); return back()->with('ok', 'Code promo supprimé.'); }
}
