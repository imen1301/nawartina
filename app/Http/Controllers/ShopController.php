<?php
namespace App\Http\Controllers;
use App\Models\{Category, Coupon, Page, Product, Subscriber};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller {
    public function home() {
        $products = Product::with('variants')->where('is_featured', true)->latest()->limit(6)->get();
        if ($products->isEmpty()) $products = Product::with('variants')->latest()->limit(6)->get();
        return view('home', ['products' => $products, 'categories' => Category::ordered()->get()]);
    }

    public function catalog(Request $r, ?Category $category = null) {
        $sort = $r->input('sort', $r->routeIs('shop.best') ? 'best' : 'featured');
        $per = in_array((int) $r->input('per', 12), [12, 24, 48]) ? (int) $r->input('per', 12) : 12;
        $q = Product::query()->with(['category', 'variants']);
        if ($category) $q->where('category_id', $category->id);
        if ($r->filled('q')) {
            $term = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], mb_strtolower(trim($r->q))) . '%';
            $q->where(fn ($w) => $w->whereRaw('LOWER(name) LIKE ?', [$term])->orWhereRaw('LOWER(COALESCE(description, \'\')) LIKE ?', [$term]));
        }
        $stock = (array) $r->input('stock', []);
        if (in_array('in', $stock) && !in_array('out', $stock)) $q->inStock();
        if (in_array('out', $stock) && !in_array('in', $stock)) $q->outOfStock();
        if ($r->boolean('promo')) $q->onSale();
        if (is_numeric($r->min)) $q->where('price', '>=', $r->min);
        if (is_numeric($r->max)) $q->where('price', '<=', $r->max);
        $sold = '(select coalesce(sum(qty), 0) from order_items where order_items.product_id = products.id)';
        match ($sort) {
            'price_asc' => $q->orderBy('price'),
            'price_desc' => $q->orderByDesc('price'),
            'name' => $q->orderBy('name'),
            'new' => $q->latest(),
            'best' => $q->orderByRaw("$sold desc")->latest(),
            default => $q->orderByDesc('is_featured')->latest(),
        };
        $title = $category?->name
            ?? ($r->routeIs('shop.best') ? 'Meilleures ventes' : ($r->filled('q') ? 'Recherche : ' . $r->q : ($r->boolean('promo') ? 'Promotions' : 'Tous les produits')));
        return view('catalog', [
            'products' => $q->paginate($per)->withQueryString(), 'category' => $category, 'title' => $title,
            'sort' => $sort, 'per' => $per, 'maxPrice' => ceil((float) Product::max('price')),
            'categories' => Category::withCount('products')->ordered()->get(),
            'inStock' => Product::inStock()->count(), 'outStock' => Product::outOfStock()->count(),
        ]);
    }

    public function product(Product $product) {
        $product->load(['images', 'variants', 'category']);
        $related = Product::with('variants')->where('id', '!=', $product->id)
            ->when($product->category_id, fn ($q) => $q->where('category_id', $product->category_id))
            ->inRandomOrder()->limit(4)->get();
        return view('product', ['product' => $product, 'related' => $related]);
    }

    public function subscribe(Request $r) {
        $d = $r->validate(['email' => 'required|email|max:190']);
        Subscriber::firstOrCreate(['email' => strtolower($d['email'])]);
        $msg = 'Merci, vous êtes inscrit(e) à notre newsletter !';
        $code = config('shop.welcome_coupon');
        if ($code && Coupon::where('code', $code)->where('is_active', true)->exists()) {
            $msg .= " Utilisez le code $code pour profiter de votre réduction sur votre première commande.";
        }
        return back()->with('ok', $msg);
    }

    public function sitemap() {
        $urls = [[url('/'), now()], [route('shop.products'), now()]];
        foreach (Category::all() as $c) $urls[] = [route('shop.category', $c), $c->updated_at];
        foreach (Page::published()->get() as $p) $urls[] = [route('page.show', $p), $p->updated_at];
        foreach (Product::select('id', 'slug', 'updated_at')->get() as $p) $urls[] = [route('shop.product', $p), $p->updated_at];
        $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($urls as [$loc, $date]) $xml .= '<url><loc>' . e($loc) . '</loc><lastmod>' . optional($date)->toAtomString() . '</lastmod></url>';
        return response($xml . '</urlset>', 200, ['Content-Type' => 'application/xml']);
    }
}
