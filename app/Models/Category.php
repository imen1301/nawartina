<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Category extends Model {
    protected $fillable = ['name', 'slug', 'image', 'position'];
    public function products() { return $this->hasMany(Product::class); }
    public function scopeOrdered($q) { return $q->orderBy('position')->orderBy('name'); }
}
