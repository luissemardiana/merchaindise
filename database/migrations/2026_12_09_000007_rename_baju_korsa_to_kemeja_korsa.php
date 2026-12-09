<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $product = DB::table('products')->where('slug', 'baju-korsa')->first();
        if ($product) {
            DB::table('products')
                ->where('id', $product->id)
                ->update([
                    'name' => 'Kemeja Korsa',
                    'updated_at' => now(),
                ]);

            $altMap = [
                'products/baju-korsa-overview.jpg' => 'Kemeja Korsa tampak depan dan belakang',
                'products/baju-korsa-studio.jpg' => 'Kemeja Korsa tampak depan',
                'products/baju-korsa-back.jpg' => 'Kemeja Korsa tampak belakang',
            ];

            foreach ($altMap as $imageUrl => $altText) {
                DB::table('product_images')
                    ->where('product_id', $product->id)
                    ->where('image_url', $imageUrl)
                    ->update([
                        'alt_text' => $altText,
                        'updated_at' => now(),
                    ]);
            }
        }

        DB::table('categories')
            ->where('slug', 'korsa')
            ->update([
                'description' => 'Kemeja korsa dan PDH organisasi berbahan American Drill yang rapi dan tahan lama.',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        // Intentionally left empty to preserve product naming.
    }
};
