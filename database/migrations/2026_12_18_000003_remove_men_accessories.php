<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void {
        // remove the old sample data (Men, Accessories, Women...) so the seeder can recreate the new categories
        DB::table('products')->whereIn('name', ['Linen Blend Blazer', 'Ribbed Knit Top', 'Wide Leg Trousers', 'Leather Shoulder Bag', 'Minimal Strappy Heels', 'Oversized Sunglasses', 'Satin Slip Dress'])->delete();
        DB::table('categories')->whereIn('slug', ['women', 'men', 'dresses', 'tops', 'shoes', 'bags', 'accessories'])->delete();
    }
    public function down(): void {}
};
