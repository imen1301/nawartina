<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ShippingRate extends Model {
    protected $fillable = ['governorate', 'fee'];
    public static function feeFor(?string $governorate): float {
        if ($governorate && ($r = static::where('governorate', $governorate)->first())) return (float) $r->fee;
        return (float) (Setting::content()['default_shipping_fee'] ?? 0);
    }
    public static function map(): array {
        $default = (float) (Setting::content()['default_shipping_fee'] ?? 0);
        $rates = static::pluck('fee', 'governorate')->all();
        $out = [];
        foreach (config('shop.governorates') as $g) $out[$g] = (float) ($rates[$g] ?? $default);
        return $out;
    }
}
