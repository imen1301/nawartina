<?php
namespace Tests\Feature;
use App\Models\{Category, Coupon, Order, Page, Product, ProductVariant, ShippingRate, User};
use App\Support\Totp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopTest extends TestCase {
    use RefreshDatabase;

    private function product(array $o = []): Product {
        $cat = Category::firstOrCreate(['slug' => 'robes'], ['name' => 'Robes']);
        return Product::create(array_merge(['category_id' => $cat->id, 'name' => 'Robe Rose', 'price' => 100, 'stock' => 10], $o));
    }
    private function checkoutData(): array {
        return ['name' => 'Sarra Ben Ali', 'phone' => '20 123 456', 'governorate' => 'Tunis', 'address' => '12 rue de la Liberté'];
    }
    private function admin(): User { return User::create(['name' => 'A', 'email' => 'a@t.tn', 'password' => 'Secret12345', 'role' => 'admin']); }
    private function client(): User { return User::create(['name' => 'C', 'email' => 'c@t.tn', 'password' => 'Secret12345', 'role' => 'client']); }

    public function test_home_and_static_pages_load(): void {
        ShippingRate::create(['governorate' => 'Tunis', 'fee' => 7]);
        Page::create(['slug' => 'faq', 'title' => 'FAQ', 'content' => '## Test', 'footer_group' => 'care']);
        $this->get('/')->assertOk()->assertSee('NAWARTINA')->assertSee('FAQ');
        $this->get('/pages/faq')->assertOk()->assertSee('Test');
        $this->get('/contact')->assertOk();
        $this->get('/suivi')->assertOk();
        $this->get('/sitemap.xml')->assertOk();
    }

    public function test_catalog_search_category_and_promo(): void {
        $this->product();
        $this->product(['name' => 'Jupe Noire', 'price' => 50, 'compare_price' => 80]);
        $this->get('/produits?q=rose')->assertOk()->assertSee('Robe Rose')->assertDontSee('Jupe Noire');
        $this->get('/produits?promo=1')->assertOk()->assertSee('Jupe Noire')->assertDontSee('Robe Rose');
        $this->get('/categorie/robes')->assertOk()->assertSee('Robe Rose');
        $this->get('/produits?sort=price_asc')->assertOk();
    }

    public function test_product_page_uses_slug_and_shows_variants(): void {
        $p = $this->product(['stock' => 3]);
        $p->variants()->create(['size' => 'M', 'color' => 'Rose', 'stock' => 3]);
        $this->get('/produit/' . $p->slug)->assertOk()->assertSee('Robe Rose')->assertSee('100 DT')->assertSee('Taille');
    }

    public function test_checkout_with_variant_adds_shipping_and_decrements_stock(): void {
        ShippingRate::create(['governorate' => 'Tunis', 'fee' => 7]);
        $p = $this->product(['stock' => 3]);
        $v = $p->variants()->create(['size' => 'M', 'color' => 'Rose', 'stock' => 3]);
        $this->withSession(['cart' => ["{$p->id}:{$v->id}" => 1]])->post('/commander', $this->checkoutData())->assertRedirect();
        $o = Order::first();
        $this->assertSame(107.0, (float) $o->total);
        $this->assertSame(7.0, (float) $o->shipping_fee);
        $this->assertSame(2, $v->fresh()->stock);
        $this->assertSame(2, $p->fresh()->stock);
        $this->assertSame('M', $o->items->first()->size);
    }

    public function test_free_shipping_above_threshold(): void {
        ShippingRate::create(['governorate' => 'Tunis', 'fee' => 7]);
        $p = $this->product(['price' => 300]);
        $this->withSession(['cart' => ["{$p->id}:0" => 1]])->post('/commander', $this->checkoutData());
        $this->assertSame(0.0, (float) Order::first()->shipping_fee);
        $this->assertSame(300.0, (float) Order::first()->total);
    }

    public function test_coupon_is_applied_and_counted(): void {
        ShippingRate::create(['governorate' => 'Tunis', 'fee' => 7]);
        Coupon::create(['code' => 'TEST10', 'type' => 'percent', 'value' => 10]);
        $p = $this->product();
        $this->withSession(['cart' => ["{$p->id}:0" => 1], 'coupon' => 'TEST10'])->post('/commander', $this->checkoutData());
        $o = Order::first();
        $this->assertSame(10.0, (float) $o->discount);
        $this->assertSame(97.0, (float) $o->total);
        $this->assertSame(1, Coupon::first()->used);
    }

    public function test_cannot_oversell(): void {
        ShippingRate::create(['governorate' => 'Tunis', 'fee' => 7]);
        $p = $this->product(['stock' => 1]);
        $this->withSession(['cart' => ["{$p->id}:0" => 2]])->post('/commander', $this->checkoutData())->assertRedirect(route('cart.index'));
        $this->assertSame(0, Order::count());
        $this->assertSame(1, $p->fresh()->stock);
    }

    public function test_customer_can_cancel_pending_order_and_stock_returns(): void {
        $p = $this->product(['stock' => 5]);
        $u = $this->client();
        $o = Order::create(['user_id' => $u->id, 'name' => 'C', 'phone' => '20123456', 'address' => 'x', 'governorate' => 'Tunis', 'total' => 100, 'status' => 'pending']);
        $o->items()->create(['product_id' => $p->id, 'name' => 'Robe Rose', 'price' => 100, 'qty' => 2]);
        $this->actingAs($u)->post("/mes-commandes/{$o->id}/annuler")->assertRedirect();
        $this->assertSame('cancelled', $o->fresh()->status);
        $this->assertSame(7, $p->fresh()->stock);
    }

    public function test_tracking_requires_matching_phone(): void {
        $o = Order::create(['name' => 'C', 'phone' => '20 123 456', 'address' => 'x', 'governorate' => 'Tunis', 'total' => 100]);
        $this->post('/suivi', ['number' => $o->id, 'phone' => '99999999'])->assertSessionHas('err');
        $this->post('/suivi', ['number' => $o->id, 'phone' => '20123456'])->assertOk()->assertSee('Commande n° ' . $o->id);
    }

    public function test_admin_area_is_protected(): void {
        $this->get('/admin')->assertRedirect('/connexion');
        $this->actingAs($this->client())->get('/admin')->assertForbidden();
        $admin = $this->admin();
        $this->actingAs($admin)->get('/admin')->assertOk();
        foreach (['products', 'orders', 'customers', 'coupons', 'shipping', 'pages', 'messages', 'subscribers', 'settings', 'security', 'logs', 'categories'] as $r) {
            $this->actingAs($admin)->get("/admin/$r")->assertOk();
        }
    }

    public function test_admin_can_create_product_with_variants(): void {
        $this->actingAs($this->admin())->post('/admin/products', [
            'name' => 'Robe Test', 'price' => 80, 'stock' => 0,
            'variants' => [['size' => 'S', 'color' => 'Noir', 'stock' => 4], ['size' => 'M', 'color' => 'Noir', 'stock' => 6]],
        ])->assertRedirect(route('admin.products.index'));
        $p = Product::where('name', 'Robe Test')->first();
        $this->assertNotNull($p->slug);
        $this->assertSame(2, $p->variants()->count());
        $this->assertSame(10, $p->stock);
    }

    public function test_login_is_rate_limited(): void {
        $u = $this->client();
        for ($i = 0; $i < 5; $i++) $this->post('/connexion', ['email' => $u->email, 'password' => 'bad']);
        $this->post('/connexion', ['email' => $u->email, 'password' => 'Secret12345'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_two_factor_is_required_when_enabled(): void {
        $secret = Totp::secret();
        $u = $this->admin();
        $u->forceFill(['two_factor_secret' => $secret, 'two_factor_confirmed_at' => now(), 'two_factor_recovery_codes' => []])->save();
        $this->post('/connexion', ['email' => $u->email, 'password' => 'Secret12345'])->assertRedirect(route('two-factor'));
        $this->assertGuest();
        $pending = ['tfa_user' => $u->id, 'tfa_at' => time()];
        $this->withSession($pending)->post('/connexion/verification', ['otp' => '000000'])->assertSessionHasErrors('otp');
        $this->assertGuest();
        $this->withSession($pending)->post('/connexion/verification', ['otp' => Totp::code($secret)])->assertRedirect();
        $this->assertAuthenticatedAs($u);
    }

    public function test_register_needs_captcha(): void {
        $this->post('/inscription', ['name' => 'X', 'email' => 'x@t.tn', 'password' => 'Secret123', 'password_confirmation' => 'Secret123'])->assertSessionHasErrors('captcha');
        $this->assertSame(0, User::where('email', 'x@t.tn')->count());
    }

    public function test_newsletter_subscription_and_export(): void {
        $this->post('/newsletter', ['email' => 'Fan@Test.tn'])->assertSessionHas('ok');
        $res = $this->actingAs($this->admin())->get('/admin/subscribers/export');
        $res->assertOk();
        $this->assertStringContainsString('fan@test.tn', $res->streamedContent());
    }
}
