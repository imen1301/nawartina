<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('categories', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('slug')->unique(); $t->timestamps();
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name'); $t->text('description')->nullable();
            $t->decimal('price', 10, 2); $t->unsignedInteger('stock')->default(0);
            $t->string('image')->nullable(); $t->boolean('is_featured')->default(false);
            $t->timestamps();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name'); $t->string('phone'); $t->string('address');
            $t->decimal('total', 10, 2); $t->string('status')->default('pending');
            $t->timestamps();
        });
        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name'); $t->decimal('price', 10, 2); $t->unsignedInteger('qty');
            $t->timestamps();
        });
        Schema::create('subscribers', function (Blueprint $t) {
            $t->id(); $t->string('email')->unique(); $t->timestamps();
        });
    }
    public function down(): void {
        foreach (['subscribers','order_items','orders','products','categories'] as $n) Schema::dropIfExists($n);
    }
};
