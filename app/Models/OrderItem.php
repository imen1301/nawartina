<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class OrderItem extends Model {
    protected $fillable = ['order_id', 'product_id', 'variant_id', 'name', 'size', 'color', 'price', 'qty'];
    public function order() { return $this->belongsTo(Order::class); }
    public function getOptionsAttribute(): string {
        return trim(($this->size ? 'Taille ' . $this->size : '') . ($this->size && $this->color ? ' · ' : '') . ($this->color ?: ''));
    }
}
