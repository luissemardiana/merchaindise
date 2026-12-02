<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $disk = Storage::disk('public');

        $slugAssets = [
            'varsity-triwear-26' => 'assets/images/hmp-ugm-work-jacket.png',
            'identity-heavy-tee' => 'assets/images/kaos-mba-studio.jpg',
            'work-jacket-arunika' => 'assets/images/work-jacket-arunika-studio.jpg',
        ];

        foreach ($slugAssets as $slug => $assetRelative) {
            $source = public_path($assetRelative);
            if (! is_file($source)) {
                continue;
            }

            $targetPath = 'products/' . basename($source);
            $disk->put($targetPath, file_get_contents($source));

            $product = DB::table('products')->where('slug', $slug)->first();
            if (! $product) {
                continue;
            }

            $existingImage = DB::table('product_images')
                ->where('product_id', $product->id)
                ->orderBy('sort_order')
                ->first();

            if ($existingImage) {
                DB::table('product_images')
                    ->where('id', $existingImage->id)
                    ->update(['image_url' => $targetPath, 'updated_at' => now()]);
            } else {
                DB::table('product_images')->insert([
                    'product_id' => $product->id,
                    'image_url' => $targetPath,
                    'alt_text' => $product->name,
                    'sort_order' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Intentionally left empty to preserve product media.
    }
};
