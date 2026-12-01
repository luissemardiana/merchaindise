<?php

namespace Database\Seeders;

use App\Models\BankAccount;
use App\Models\Category;
use App\Models\Motif;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductSizeChart;
use App\Models\ProductVariant;
use App\Models\SiteSetting;
use App\Models\Size;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TriwearSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@triwear.test'],
            [
                'name' => 'TRIWEAR Admin',
                'password' => Hash::make('ChangeMe123!'),
                'email_verified_at' => now(),
            ]
        );

        $categories = [
            [
                'slug' => 'jaket',
                'name' => 'Jaket',
                'description' => 'Silhouette kampus yang terstruktur dan berkarakter.',
                'image_url' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=900&q=85',
            ],
            [
                'slug' => 'batik',
                'name' => 'Batik',
                'description' => 'Warisan motif, disusun untuk generasi berikutnya.',
                'image_url' => 'https://images.unsplash.com/photo-1598032895397-b9472444bf93?auto=format&fit=crop&w=900&q=85',
            ],
            [
                'slug' => 'kaos',
                'name' => 'Kaos',
                'description' => 'Essential everyday dengan sikap kolektif.',
                'image_url' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=85',
            ],
        ];

        $categoryMap = [];
        foreach ($categories as $cat) {
            $categoryMap[$cat['slug']] = Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        $sizesData = [
            ['code' => 'P_LENGTH', 'display_name' => 'P - Panjang', 'sort_order' => 1],
            ['code' => 'L_WIDTH', 'display_name' => 'L - Lebar', 'sort_order' => 2],
            ['code' => 'S', 'display_name' => 'S', 'sort_order' => 3],
            ['code' => 'M', 'display_name' => 'M', 'sort_order' => 4],
            ['code' => 'L', 'display_name' => 'L', 'sort_order' => 5],
            ['code' => 'XL', 'display_name' => 'XL', 'sort_order' => 6],
            ['code' => 'XXL', 'display_name' => 'XXL', 'sort_order' => 7],
            ['code' => 'XXXL', 'display_name' => 'XXXL', 'sort_order' => 8],
        ];

        $sizes = [];
        foreach ($sizesData as $s) {
            $sizes[] = Size::updateOrCreate(['code' => $s['code']], $s);
        }

        $productsData = [
            [
                'category_slug' => 'jaket',
                'name' => 'Jaket HMP UGM',
                'slug' => 'varsity-triwear-26',
                'description' => 'Pre-order 1-5 November 2026. Model jaket resleting dengan kerah, warna blue navy, bahan superdenim dengan full furing, resleting depan berbahan logam, satu saku dada dengan resleting dan dua saku samping. Detail bordir berwarna putih. Tersedia dalam dua pilihan cutting: regular dan boxy.',
                'material' => 'Blue navy superdenim dengan full furing',
                'price' => 250000,
                'stock' => 42,
                'is_featured' => true,
                'images' => [
                    ['url' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=1000&q=85', 'alt' => 'Jaket varsity depan', 'sort' => 1],
                    ['url' => 'https://images.unsplash.com/photo-1548883354-7622d03aca27?auto=format&fit=crop&w=1000&q=85', 'alt' => 'Jaket varsity detail', 'sort' => 2],
                ],
                'charts' => [
                    ['label' => 'S', 'length_cm' => 66, 'width_cm' => 54, 'notes' => 'Regular fit', 'sort_order' => 1],
                    ['label' => 'M', 'length_cm' => 68, 'width_cm' => 57, 'notes' => 'Regular fit', 'sort_order' => 2],
                    ['label' => 'L', 'length_cm' => 70, 'width_cm' => 60, 'notes' => 'Regular fit', 'sort_order' => 3],
                    ['label' => 'XL', 'length_cm' => 72, 'width_cm' => 63, 'notes' => 'Regular fit', 'sort_order' => 4],
                ],
                'variants' => [
                    ['variant_type' => 'fit', 'variant_name' => 'Regular Fit', 'stock' => 20],
                    ['variant_type' => 'fit', 'variant_name' => 'Boxy Fit', 'stock' => 22],
                ],
                'motifs' => [],
            ],
            [
                'category_slug' => 'batik',
                'name' => 'Batik Akademia',
                'slug' => 'batik-akademia',
                'description' => 'Batik kontemporer dengan motif arsitektur kampus yang dirancang eksklusif.',
                'material' => 'Katun primissima',
                'price' => 365000,
                'stock' => 36,
                'is_featured' => true,
                'images' => [
                    ['url' => 'https://images.unsplash.com/photo-1603252109303-2751441dd157?auto=format&fit=crop&w=1000&q=85', 'alt' => 'Batik Akademia', 'sort' => 1],
                ],
                'charts' => [
                    ['label' => 'S', 'length_cm' => 68, 'width_cm' => 50, 'notes' => '', 'sort_order' => 1],
                    ['label' => 'M', 'length_cm' => 70, 'width_cm' => 53, 'notes' => '', 'sort_order' => 2],
                    ['label' => 'L', 'length_cm' => 72, 'width_cm' => 56, 'notes' => '', 'sort_order' => 3],
                    ['label' => 'XL', 'length_cm' => 74, 'width_cm' => 59, 'notes' => '', 'sort_order' => 4],
                ],
                'variants' => [],
                'motifs' => [
                    ['name' => 'Motif Arsitektur', 'stock' => 18],
                    ['name' => 'Motif Garuda', 'stock' => 18],
                ],
            ],
            [
                'category_slug' => 'kaos',
                'name' => 'Identity Heavy Tee',
                'slug' => 'identity-heavy-tee',
                'description' => 'Kaos heavyweight dengan siluet relaxed dan grafis TRIWEAR.',
                'material' => 'Cotton combed 24s',
                'price' => 185000,
                'stock' => 70,
                'is_featured' => true,
                'images' => [
                    ['url' => 'https://images.unsplash.com/photo-1503341504253-dff4815485f1?auto=format&fit=crop&w=1000&q=85', 'alt' => 'Identity tee', 'sort' => 1],
                ],
                'charts' => [
                    ['label' => 'S', 'length_cm' => 67, 'width_cm' => 50, 'notes' => 'Relaxed fit', 'sort_order' => 1],
                    ['label' => 'M', 'length_cm' => 70, 'width_cm' => 53, 'notes' => 'Relaxed fit', 'sort_order' => 2],
                    ['label' => 'L', 'length_cm' => 73, 'width_cm' => 56, 'notes' => 'Relaxed fit', 'sort_order' => 3],
                    ['label' => 'XL', 'length_cm' => 76, 'width_cm' => 59, 'notes' => 'Relaxed fit', 'sort_order' => 4],
                ],
                'variants' => [
                    ['variant_type' => 'color', 'variant_name' => 'Navy', 'stock' => 35],
                    ['variant_type' => 'color', 'variant_name' => 'White', 'stock' => 35],
                ],
                'motifs' => [],
            ],
            [
                'category_slug' => 'jaket',
                'name' => 'Work Jacket Arunika',
                'slug' => 'work-jacket-arunika',
                'description' => 'Outerwear kerja yang clean, kuat, dan siap menemani aktivitas kampus.',
                'material' => 'Canvas cotton',
                'price' => 425000,
                'stock' => 21,
                'is_featured' => false,
                'images' => [
                    ['url' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=1000&q=85', 'alt' => 'Work jacket', 'sort' => 1],
                ],
                'charts' => [
                    ['label' => 'M', 'length_cm' => 69, 'width_cm' => 58, 'notes' => 'Boxy fit', 'sort_order' => 1],
                    ['label' => 'L', 'length_cm' => 71, 'width_cm' => 61, 'notes' => 'Boxy fit', 'sort_order' => 2],
                ],
                'variants' => [],
                'motifs' => [],
            ],
        ];

        foreach ($productsData as $pData) {
            $product = Product::updateOrCreate(
                ['slug' => $pData['slug']],
                [
                    'category_id' => $categoryMap[$pData['category_slug']]->id,
                    'name' => $pData['name'],
                    'description' => $pData['description'],
                    'material' => $pData['material'],
                    'price' => $pData['price'],
                    'stock' => $pData['stock'],
                    'is_featured' => $pData['is_featured'],
                ]
            );

            if ($product->images()->count() === 0) {
                foreach ($pData['images'] as $img) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_url' => $img['url'],
                        'alt_text' => $img['alt'],
                        'sort_order' => $img['sort'],
                    ]);
                }
            }

            if ($product->sizes()->count() === 0) {
                $syncData = [];
                foreach ($sizes as $sz) {
                    $syncData[$sz->id] = ['stock' => 10];
                }
                $product->sizes()->sync($syncData);
            }

            if ($product->sizeCharts()->count() === 0) {
                foreach ($pData['charts'] as $chart) {
                    ProductSizeChart::create([
                        'product_id' => $product->id,
                        ...$chart,
                    ]);
                }
            }

            if ($product->variants()->count() === 0) {
                foreach ($pData['variants'] as $variant) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        ...$variant,
                    ]);
                }
            }

            if ($product->motifs()->count() === 0) {
                foreach ($pData['motifs'] as $motif) {
                    Motif::create([
                        'product_id' => $product->id,
                        ...$motif,
                    ]);
                }
            }
        }

        foreach (['jaket', 'batik', 'kaos', 'custom'] as $key) {
            DB::table('order_sequences')->updateOrInsert(
                ['category_key' => $key],
                ['last_number' => 0]
            );
        }

        BankAccount::firstOrCreate(
            ['account_number' => '1234567890'],
            [
                'bank_name' => 'BCA',
                'account_name' => 'TRIWEAR INDONESIA',
                'is_active' => true,
            ]
        );

        SiteSetting::updateOrCreate(['setting_key' => 'whatsapp_number'], ['setting_value' => '6285600604388']);
        SiteSetting::updateOrCreate(['setting_key' => 'instagram_url'], ['setting_value' => 'https://instagram.com/']);
    }
}
