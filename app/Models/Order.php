<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Order extends Model {
    public const STATUSES = ['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'];
    public const LABELS = ['pending' => 'En attente', 'confirmed' => 'Confirmée', 'shipped' => 'Expédiée', 'delivered' => 'Livrée', 'cancelled' => 'Annulée'];
    protected $fillable = ['user_id', 'name', 'phone', 'address', 'governorate', 'subtotal', 'discount', 'shipping_fee', 'coupon_code', 'total', 'status', 'tracking_number', 'carrier'];

    public function items() { return $this->hasMany(OrderItem::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function getStatusLabelAttribute(): string { return self::LABELS[$this->status] ?? $this->status; }
    public function canBeCancelledByCustomer(): bool { return $this->status === 'pending'; }

    /** Annule la commande et remet le stock (une seule fois). */
    public function cancel(): void {
        if ($this->status === 'cancelled') return;
        foreach ($this->items as $i) {
            if ($i->variant_id && ($v = ProductVariant::find($i->variant_id))) $v->increment('stock', $i->qty);
            if ($i->product_id && ($p = Product::find($i->product_id))) $p->increment('stock', $i->qty);
        }
        if ($this->coupon_code) Coupon::where('code', $this->coupon_code)->where('used', '>', 0)->decrement('used');
        $this->update(['status' => 'cancelled']);
    }

    public static function normalizePhone(string $p): string { return preg_replace('/\D+/', '', $p); }
}
