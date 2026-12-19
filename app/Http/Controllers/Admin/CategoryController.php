<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class CategoryController extends Controller {
    private const IMG = 'nullable|file|mimes:jpg,jpeg,png,webp|max:6144';
    public function index() { return view('admin.categories', ['categories' => Category::withCount('products')->ordered()->get()]); }
    public function store(Request $r) {
        $d = $r->validate(['name' => 'required|max:80|unique:categories,name', 'image' => self::IMG]);
        $slug = Str::slug($d['name']) ?: Str::random(8);
        if (Category::where('slug', $slug)->exists()) $slug .= '-' . Str::random(4);
        $img = $r->hasFile('image') ? Media::store($r->file('image'), 'categories') : null;
        Category::create(['name' => $d['name'], 'slug' => $slug, 'image' => $img, 'position' => (int) Category::max('position') + 1]);
        return back()->with('ok', 'Catégorie ajoutée.');
    }
    public function update(Request $r, Category $category) {
        $d = $r->validate(['position' => 'required|integer|min:0|max:999', 'image' => self::IMG]);
        $data = ['position' => $d['position']];
        if ($r->hasFile('image')) { Media::delete($category->image); $data['image'] = Media::store($r->file('image'), 'categories'); }
        elseif ($r->boolean('remove_image') && $category->image) { Media::delete($category->image); $data['image'] = null; }
        $category->update($data);
        return back()->with('ok', 'Catégorie modifiée.');
    }
    public function destroy(Category $category) {
        Media::delete($category->image);
        $category->delete();
        return back()->with('ok', 'Catégorie supprimée.');
    }
}
