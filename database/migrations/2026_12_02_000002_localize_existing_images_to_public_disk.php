<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $disk = Storage::disk('public');

        $slugLocalAssets = [
            'varsity-triwear-26' => 'assets/images/hmp-ugm-work-jacket.png',
            'batik-akademia' => 'assets/images/batik-couple.png',
        ];

        $productImages = DB::table('product_images')
            ->leftJoin('products', 'products.id', '=', 'product_images.product_id')
            ->select('product_images.id', 'product_images.image_url', 'products.slug as product_slug')
            ->get();

        foreach ($productImages as $row) {
            $url = (string) ($row->image_url ?? '');
            $slug = (string) ($row->product_slug ?? '');

            // For featured seeded products, preserve their storefront local asset in public storage.
            if (isset($slugLocalAssets[$slug]) && str_contains($url, 'images.unsplash.com')) {
                $localSource = public_path($slugLocalAssets[$slug]);
                if (is_file($localSource)) {
                    $targetPath = 'products/' . basename($localSource);
                    if (! $disk->exists($targetPath)) {
                        $disk->put($targetPath, file_get_contents($localSource));
                    }
                    DB::table('product_images')->where('id', $row->id)->update(['image_url' => $targetPath]);
                    continue;
                }
            }

            $newPath = $this->localizeImage($disk, $url, 'products', 'product-' . $row->id);
            if ($newPath !== null && $newPath !== $url) {
                DB::table('product_images')->where('id', $row->id)->update(['image_url' => $newPath]);
            }
        }

        $categories = DB::table('categories')->select('id', 'image_url')->get();
        foreach ($categories as $cat) {
            $url = (string) ($cat->image_url ?? '');
            $newPath = $this->localizeImage($disk, $url, 'categories', 'category-' . $cat->id);
            if ($newPath !== null && $newPath !== $url) {
                DB::table('categories')->where('id', $cat->id)->update(['image_url' => $newPath]);
            }
        }
    }

    public function down(): void
    {
        // Intentionally left empty to preserve uploaded/localized media files.
    }

    private function localizeImage($disk, string $url, string $directory, string $prefix): ?string
    {
        if ($url === '') {
            return null;
        }

        // Already a relative path on the public disk.
        if (! str_starts_with($url, 'http://') && ! str_starts_with($url, 'https://') && ! str_starts_with($url, '/')) {
            return $url;
        }

        // Local public/ file path.
        if (str_starts_with($url, '/')) {
            $localFile = public_path(ltrim($url, '/'));
            if (! is_file($localFile)) {
                return null;
            }
            $targetPath = $directory . '/' . $prefix . '-' . basename($localFile);
            if (! $disk->exists($targetPath)) {
                $disk->put($targetPath, file_get_contents($localFile));
            }
            return $targetPath;
        }

        // Remote HTTP/HTTPS URL: download once into public disk.
        try {
            $response = Http::timeout(15)->get($url);
            if (! $response->successful() || $response->body() === '') {
                return null;
            }

            $contentType = strtolower((string) $response->header('Content-Type'));
            $ext = match (true) {
                str_contains($contentType, 'png') => 'png',
                str_contains($contentType, 'webp') => 'webp',
                str_contains($contentType, 'gif') => 'gif',
                default => 'jpg',
            };

            $targetPath = $directory . '/' . $prefix . '.' . $ext;
            $disk->put($targetPath, $response->body());

            return $targetPath;
        } catch (\Throwable) {
            return null;
        }
    }
};
