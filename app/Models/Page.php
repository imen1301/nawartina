<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class Page extends Model {
    protected $fillable = ['slug', 'title', 'content', 'footer_group', 'position', 'is_published'];
    protected $casts = ['is_published' => 'boolean'];
    public function scopePublished($q) { return $q->where('is_published', true); }
    public function scopeOrdered($q) { return $q->orderBy('position')->orderBy('title'); }
    public function getHtmlAttribute(): string {
        return Str::markdown((string) $this->content, ['html_input' => 'escape', 'allow_unsafe_links' => false]);
    }
}
