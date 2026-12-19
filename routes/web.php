<?php
use App\Http\Controllers\{ShopController, CartController, AuthController, FavoriteController, PageController, CustomerOrderController};
use App\Http\Controllers\Admin as A;
use App\Http\Middleware\{AdminOnly, LogAdminActivity, SecurityHeaders, SetLocale};
use Illuminate\Support\Facades\Route;

Route::middleware([SetLocale::class, SecurityHeaders::class])->group(function () {

    // ---------- Boutique ----------
    Route::get('/', [ShopController::class, 'home'])->name('shop.home');
    Route::get('/produits', [ShopController::class, 'catalog'])->name('shop.products');
    Route::get('/meilleures-ventes', [ShopController::class, 'catalog'])->name('shop.best');
    Route::get('/categorie/{category:slug}', [ShopController::class, 'catalog'])->name('shop.category');
    Route::get('/produit/{product:slug}', [ShopController::class, 'product'])->name('shop.product');
    Route::post('/newsletter', [ShopController::class, 'subscribe'])->middleware('throttle:5,1')->name('subscribe');
    Route::get('/sitemap.xml', [ShopController::class, 'sitemap'])->name('sitemap');

    Route::get('/pages/{page:slug}', [PageController::class, 'show'])->name('page.show');
    Route::get('/contact', [PageController::class, 'contact'])->name('contact');
    Route::post('/contact', [PageController::class, 'send'])->middleware('throttle:5,1')->name('contact.send');

    // ---------- Favoris ----------
    Route::get('/favoris', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favoris/{product:id}', [FavoriteController::class, 'toggle'])->middleware('throttle:60,1')->name('favorites.toggle');

    // ---------- Panier et commande ----------
    Route::get('/panier', [CartController::class, 'index'])->name('cart.index');
    Route::post('/panier/ajouter/{product:id}', [CartController::class, 'add'])->middleware('throttle:30,1')->name('cart.add');
    Route::post('/panier/code', [CartController::class, 'applyCoupon'])->middleware('throttle:10,1')->name('cart.coupon');
    Route::delete('/panier/code', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');
    Route::patch('/panier/{key}', [CartController::class, 'update'])->where('key', '[0-9]+:[0-9]+')->name('cart.update');
    Route::delete('/panier/{key}', [CartController::class, 'remove'])->where('key', '[0-9]+:[0-9]+')->name('cart.remove');
    Route::post('/commander', [CartController::class, 'checkout'])->middleware('throttle:5,1')->name('checkout');
    Route::get('/merci/{order}', [CartController::class, 'thanks'])->name('order.thanks');

    // ---------- Suivi de commande (sans compte) ----------
    Route::get('/suivi', [CustomerOrderController::class, 'trackForm'])->name('track');
    Route::post('/suivi', [CustomerOrderController::class, 'trackLookup'])->middleware('throttle:10,1')->name('track.lookup');

    // ---------- Compte ----------
    Route::middleware('guest')->group(function () {
        Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/connexion', [AuthController::class, 'login'])->middleware('throttle:10,1');
        Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
        Route::post('/inscription', [AuthController::class, 'register'])->middleware('throttle:5,1');
        Route::get('/connexion/verification', [AuthController::class, 'showTwoFactor'])->name('two-factor');
        Route::post('/connexion/verification', [AuthController::class, 'verifyTwoFactor'])->middleware('throttle:10,1');
    });
    Route::middleware('auth')->group(function () {
        Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');
        Route::get('/mes-commandes', [CustomerOrderController::class, 'index'])->name('my.orders');
        Route::get('/mes-commandes/{order}', [CustomerOrderController::class, 'show'])->name('my.orders.show');
        Route::post('/mes-commandes/{order}/annuler', [CustomerOrderController::class, 'cancel'])->name('my.orders.cancel');
    });

    // ---------- Administration ----------
    Route::prefix('admin')->name('admin.')->middleware(['auth', AdminOnly::class, LogAdminActivity::class, 'throttle:120,1'])->group(function () {
        Route::get('/', [A\DashboardController::class, 'index'])->name('dashboard');
        Route::resource('products', A\ProductController::class)->except('show');

        Route::get('categories', [A\CategoryController::class, 'index'])->name('categories.index');
        Route::post('categories', [A\CategoryController::class, 'store'])->name('categories.store');
        Route::put('categories/{category}', [A\CategoryController::class, 'update'])->name('categories.update');
        Route::delete('categories/{category}', [A\CategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('orders', [A\OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [A\OrderController::class, 'show'])->name('orders.show');
        Route::get('orders/{order}/imprimer', [A\OrderController::class, 'print'])->name('orders.print');
        Route::patch('orders/{order}', [A\OrderController::class, 'update'])->name('orders.update');

        Route::get('customers', [A\CustomerController::class, 'index'])->name('customers.index');

        Route::get('coupons', [A\CouponController::class, 'index'])->name('coupons.index');
        Route::post('coupons', [A\CouponController::class, 'store'])->name('coupons.store');
        Route::patch('coupons/{coupon}', [A\CouponController::class, 'toggle'])->name('coupons.toggle');
        Route::delete('coupons/{coupon}', [A\CouponController::class, 'destroy'])->name('coupons.destroy');

        Route::get('shipping', [A\ShippingController::class, 'edit'])->name('shipping.edit');
        Route::put('shipping', [A\ShippingController::class, 'update'])->name('shipping.update');

        Route::resource('pages', A\PageController::class)->except('show');

        Route::get('messages', [A\MessageController::class, 'index'])->name('messages.index');
        Route::patch('messages/{message}', [A\MessageController::class, 'read'])->name('messages.read');
        Route::delete('messages/{message}', [A\MessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('subscribers', [A\SubscriberController::class, 'index'])->name('subscribers.index');
        Route::get('subscribers/export', [A\SubscriberController::class, 'export'])->name('subscribers.export');
        Route::delete('subscribers/{subscriber}', [A\SubscriberController::class, 'destroy'])->name('subscribers.destroy');

        Route::get('settings', [A\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [A\SettingController::class, 'update'])->name('settings.update');
        Route::delete('settings', [A\SettingController::class, 'reset'])->name('settings.reset');

        Route::get('account', [A\AccountController::class, 'edit'])->name('account.edit');
        Route::put('account', [A\AccountController::class, 'update'])->name('account.update');
        Route::get('security', [A\TwoFactorController::class, 'index'])->name('security.edit');
        Route::post('security', [A\TwoFactorController::class, 'enable'])->middleware('throttle:10,1')->name('security.enable');
        Route::delete('security', [A\TwoFactorController::class, 'disable'])->middleware('throttle:10,1')->name('security.disable');
        Route::get('logs', [A\LogController::class, 'index'])->name('logs.index');
    });
});
