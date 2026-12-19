<?php
namespace App\Support;
class Money {
    public static function fmt($value): string {
        $v = (float) $value;
        $dec = abs($v - round($v)) < 0.005 ? 0 : 2;
        return number_format($v, $dec, ',', ' ') . ' DT';
    }
}
