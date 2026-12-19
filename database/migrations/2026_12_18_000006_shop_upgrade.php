<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};
use Illuminate\Support\Str;
return new class extends Migration {
    public function up(): void {
        Schema::table('products', function (Blueprint $t) {
            $t->string('slug')->nullable()->unique();
            $t->decimal('compare_price', 10, 2)->nullable();
        });
        foreach (DB::table('products')->get() as $p) {
            DB::table('products')->where('id', $p->id)->update(['slug' => (Str::slug($p->name) ?: 'produit') . '-' . $p->id]);
        }

        Schema::create('product_images', function (Blueprint $t) {
            $t->id(); $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->string('path'); $t->unsignedInteger('position')->default(0); $t->timestamps();
        });
        foreach (DB::table('products')->whereNotNull('image')->get() as $p) {
            DB::table('product_images')->insert(['product_id' => $p->id, 'path' => $p->image, 'position' => 0, 'created_at' => now(), 'updated_at' => now()]);
        }

        Schema::create('product_variants', function (Blueprint $t) {
            $t->id(); $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->string('size')->nullable(); $t->string('color')->nullable();
            $t->unsignedInteger('stock')->default(0); $t->timestamps();
        });

        Schema::table('order_items', function (Blueprint $t) {
            $t->unsignedBigInteger('variant_id')->nullable();
            $t->string('size')->nullable(); $t->string('color')->nullable();
        });
        Schema::table('orders', function (Blueprint $t) {
            $t->string('governorate')->nullable();
            $t->decimal('subtotal', 10, 2)->default(0);
            $t->decimal('discount', 10, 2)->default(0);
            $t->decimal('shipping_fee', 10, 2)->default(0);
            $t->string('coupon_code')->nullable();
            $t->string('tracking_number')->nullable();
            $t->string('carrier')->nullable();
        });
        Schema::table('users', function (Blueprint $t) {
            $t->text('cart')->nullable();
            $t->text('two_factor_secret')->nullable();
            $t->timestamp('two_factor_confirmed_at')->nullable();
            $t->text('two_factor_recovery_codes')->nullable();
        });

        Schema::create('coupons', function (Blueprint $t) {
            $t->id(); $t->string('code')->unique();
            $t->string('type')->default('percent');            // percent | fixed
            $t->decimal('value', 10, 2); $t->decimal('min_order', 10, 2)->default(0);
            $t->unsignedInteger('max_uses')->nullable(); $t->unsignedInteger('used')->default(0);
            $t->date('expires_at')->nullable(); $t->boolean('is_active')->default(true); $t->timestamps();
        });
        Schema::create('shipping_rates', function (Blueprint $t) {
            $t->id(); $t->string('governorate')->unique(); $t->decimal('fee', 10, 2)->default(0); $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('shipping_rates'); Schema::dropIfExists('coupons');
        Schema::dropIfExists('product_variants'); Schema::dropIfExists('product_images');
    }
};
