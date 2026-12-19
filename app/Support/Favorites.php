<?php
namespace App\Support;
use App\Models\{Favorite, Product, User};
use Illuminate\Support\Facades\Auth;

class Favorites {
    private static ?array $memo = null;

    public static function ids(): array {
        if (self::$memo === null) {
            self::$memo = Auth::check()
                ? Favorite::where('user_id', Auth::id())->pluck('product_id')->all()
                : array_map('intval', (array) session('favorites', []));
        }
        return self::$memo;
    }
    public static function has(int $productId): bool { return in_array($productId, self::ids(), true); }

    public static function toggle(Product $product): bool {
        self::$memo = null;
        if (Auth::check()) {
            $f = Favorite::where(['user_id' => Auth::id(), 'product_id' => $product->id])->first();
            if ($f) { $f->delete(); return false; }
            Favorite::create(['user_id' => Auth::id(), 'product_id' => $product->id]);
            return true;
        }
        $list = array_map('intval', (array) session('favorites', []));
        if (in_array($product->id, $list, true)) { session(['favorites' => array_values(array_diff($list, [$product->id]))]); return false; }
        $list[] = $product->id; session(['favorites' => $list]);
        return true;
    }

    public static function mergeOnLogin(User $user): void {
        foreach ((array) session('favorites', []) as $pid) {
            if (Product::whereKey($pid)->exists()) Favorite::firstOrCreate(['user_id' => $user->id, 'product_id' => (int) $pid]);
        }
        session()->forget('favorites');
        self::$memo = null;
    }
}
