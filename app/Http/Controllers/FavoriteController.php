<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Support\Favorites;
class FavoriteController extends Controller {
    public function index() {
        $products = Product::with('variants')->whereIn('id', Favorites::ids() ?: [0])->get();
        return view('favorites', ['products' => $products]);
    }
    public function toggle(Product $product) {
        $on = Favorites::toggle($product);
        return back()->with('ok', $on ? 'Ajouté à vos favoris.' : 'Retiré de vos favoris.');
    }
}
