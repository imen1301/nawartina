<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class Product extends Model {
    protected $fillable = ['category_id', 'name', 'slug', 'description', 'price', 'compare_price', 'stock', 'image', 'is_featured'];
    protected $casts = ['is_featured' => 'boolean', 'price' => 'decimal:2', 'compare_price' => 'decimal:2'];

    protected static function booted(): void {
        static::creating(function (Product $p) {
            if (!$p->slug) {
                $base = Str::slug($p->name) ?: 'produit';
                $slug = $base; $i = 2;
                while (static::where('slug', $slug)->exists()) $slug = $base . '-' . $i++;
                $p->slug = $slug;
            }
        });
    }

    public function category() { return $this->belongsTo(Category::class); }
    public function images() { return $this->hasMany(ProductImage::class)->orderBy('position')->orderBy('id'); }
    public function variants() { return $this->hasMany(ProductVariant::class)->orderBy('id'); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }

    public function getTotalStockAttribute(): int {
        return $this->variants->isNotEmpty() ? (int) $this->variants->sum('stock') : (int) $this->stock;
    }
    public function getOnSaleAttribute(): bool { return $this->compare_price !== null && (float) $this->compare_price > (float) $this->price; }
    public function getDiscountPercentAttribute(): int {
        return $this->on_sale ? (int) round((1 - $this->price / $this->compare_price) * 100) : 0;
    }
    public function scopeInStock($q) { return $q->where('stock', '>', 0); }
    public function scopeOutOfStock($q) { return $q->where('stock', '<=', 0); }
    public function scopeOnSale($q) { return $q->whereNotNull('compare_price')->whereColumn('compare_price', '>', 'price'); }
}
