<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Setting, ShippingRate};
use Illuminate\Http\Request;
class ShippingController extends Controller {
    public function edit() {
        return view('admin.shipping', ['rates' => ShippingRate::map(), 'threshold' => Setting::content()['free_shipping_threshold'], 'default' => Setting::content()['default_shipping_fee']]);
    }
    public function update(Request $r) {
        $r->validate(['rates' => 'required|array', 'rates.*' => 'required|numeric|min:0|max:1000', 'threshold' => 'required|numeric|min:0', 'default' => 'required|numeric|min:0']);
        foreach (config('shop.governorates') as $g) {
            ShippingRate::updateOrCreate(['governorate' => $g], ['fee' => (float) ($r->input('rates')[$g] ?? 0)]);
        }
        Setting::put('free_shipping_threshold', (string) $r->threshold);
        Setting::put('default_shipping_fee', (string) $r->default);
        return back()->with('ok', 'Tarifs de livraison enregistrés.');
    }
}
