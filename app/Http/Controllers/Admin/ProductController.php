<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Category, Product, ProductImage};
use App\Support\Media;
use Illuminate\Http\Request;

class ProductController extends Controller {
    public function index(Request $r) {
        $q = Product::with(['category', 'variants'])->latest();
        if ($r->filled('q')) $q->whereRaw('LOWER(name) LIKE ?', ['%' . mb_strtolower(trim($r->q)) . '%']);
        if ($r->boolean('low')) $q->where('stock', '<=', config('shop.low_stock'));
        return view('admin.products.index', ['products' => $q->paginate(15)->withQueryString(), 'low' => config('shop.low_stock')]);
    }
    public function create() { return view('admin.products.form', ['product' => new Product, 'categories' => Category::ordered()->get()]); }
    public function edit(Product $product) {
        return view('admin.products.form', ['product' => $product->load(['images', 'variants']), 'categories' => Category::ordered()->get()]);
    }

    private function rules(): array {
        return [
            'name' => 'required|string|max:160', 'category_id' => 'nullable|exists:categories,id',
            'price' => 'required|numeric|min:0|max:1000000',
            'compare_price' => 'nullable|numeric|min:0|max:1000000',
            'stock' => 'nullable|integer|min:0|max:100000', 'description' => 'nullable|string|max:5000',
            'images' => 'nullable|array|max:8', 'images.*' => 'file|mimes:jpg,jpeg,png,webp|max:6144',
            'variants' => 'nullable|array|max:60', 'variants.*.size' => 'nullable|string|max:20',
            'variants.*.color' => 'nullable|string|max:30', 'variants.*.stock' => 'nullable|integer|min:0|max:100000',
        ];
    }

    public function store(Request $r) {
        $d = $r->validate($this->rules());
        $data = collect($d)->only(['name', 'category_id', 'price', 'compare_price', 'description'])->all();
        $data['stock'] = (int) ($d['stock'] ?? 0);
        $data['is_featured'] = $r->boolean('is_featured');
        $product = Product::create($data);
        $this->save($product, $r);
        return redirect()->route('admin.products.index')->with('ok', 'Produit ajouté.');
    }

    public function update(Request $r, Product $product) {
        $d = $r->validate($this->rules());
        $data = collect($d)->only(['name', 'category_id', 'price', 'compare_price', 'description'])->all();
        $data['stock'] = (int) ($d['stock'] ?? $product->stock);
        $data['is_featured'] = $r->boolean('is_featured');
        $product->update($data);
        $this->save($product, $r);
        return redirect()->route('admin.products.index')->with('ok', 'Produit modifié.');
    }

    public function destroy(Product $product) {
        foreach ($product->images as $i) Media::delete($i->path);
        $product->delete();
        return redirect()->route('admin.products.index')->with('ok', 'Produit supprimé.');
    }

    /** Variantes (taille / couleur / stock) + photos. */
    private function save(Product $product, Request $r): void {
        $keep = [];
        foreach ((array) $r->input('variants', []) as $row) {
            $size = trim((string) ($row['size'] ?? '')); $color = trim((string) ($row['color'] ?? ''));
            if ($size === '' && $color === '') continue;
            $vd = ['size' => $size ?: null, 'color' => $color ?: null, 'stock' => (int) ($row['stock'] ?? 0)];
            if (!empty($row['id']) && ($v = $product->variants()->find($row['id']))) { $v->update($vd); $keep[] = $v->id; }
            else $keep[] = $product->variants()->create($vd)->id;
        }
        $product->variants()->whereNotIn('id', $keep ?: [0])->delete();
        if ($keep) $product->update(['stock' => (int) $product->variants()->sum('stock')]);

        foreach ((array) $r->input('remove_images', []) as $id) {
            if ($img = $product->images()->find($id)) { Media::delete($img->path); $img->delete(); }
        }
        $pos = (int) $product->images()->max('position');
        foreach ((array) $r->file('images', []) as $file) {
            ProductImage::create(['product_id' => $product->id, 'path' => Media::store($file, 'products'), 'position' => ++$pos]);
        }
        $product->update(['image' => $product->images()->first()?->path]);
    }
}
