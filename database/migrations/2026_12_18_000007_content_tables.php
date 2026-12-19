<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('pages', function (Blueprint $t) {
            $t->id(); $t->string('slug')->unique(); $t->string('title'); $t->text('content')->nullable();
            $t->string('footer_group')->nullable();            // care | about | null
            $t->unsignedInteger('position')->default(0); $t->boolean('is_published')->default(true); $t->timestamps();
        });
        Schema::create('contact_messages', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('email'); $t->string('phone')->nullable();
            $t->text('message'); $t->timestamp('read_at')->nullable(); $t->timestamps();
        });
        Schema::create('activity_logs', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('user_id')->nullable(); $t->string('action');
            $t->text('details')->nullable(); $t->string('ip', 64)->nullable(); $t->timestamps();
        });
        Schema::create('favorites', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete(); $t->timestamps();
            $t->unique(['user_id', 'product_id']);
        });
    }
    public function down(): void {
        foreach (['favorites', 'activity_logs', 'contact_messages', 'pages'] as $n) Schema::dropIfExists($n);
    }
};
