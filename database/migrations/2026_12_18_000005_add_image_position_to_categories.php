<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('categories', function (Blueprint $t) {
            $t->string('image')->nullable();
            $t->unsignedInteger('position')->default(0);
        });
    }
    public function down(): void {
        Schema::table('categories', fn (Blueprint $t) => $t->dropColumn(['image', 'position']));
    }
};
