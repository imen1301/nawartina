<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Coupon extends Model {
    protected $fillable = ['code', 'type', 'value', 'min_order', 'max_uses', 'used', 'expires_at', 'is_active'];
    protected $casts = ['is_active' => 'boolean', 'expires_at' => 'date', 'value' => 'decimal:2', 'min_order' => 'decimal:2'];

    public function isValid(float $subtotal): bool {
        if (!$this->is_active) return false;
        if ($this->expires_at && $this->expires_at->copy()->endOfDay()->isPast()) return false;
        if ($this->max_uses !== null && $this->used >= $this->max_uses) return false;
        return $subtotal >= (float) $this->min_order && $subtotal > 0;
    }
    public function discountFor(float $subtotal): float {
        $d = $this->type === 'percent' ? $subtotal * (float) $this->value / 100 : (float) $this->value;
        return round(min($d, $subtotal), 2);
    }
    public function getLabelAttribute(): string {
        return $this->type === 'percent' ? '-' . rtrim(rtrim((string) $this->value, '0'), '.') . ' %' : '-' . \App\Support\Money::fmt($this->value);
    }
}
