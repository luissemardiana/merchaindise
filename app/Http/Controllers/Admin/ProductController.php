<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Motif;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductSizeChart;
use App\Models\ProductVariant;
use App\Models\Size;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categoryId = $request->query('category_id');

        $products = Product::query()
            ->with(['category', 'images'])
            ->withCount(['variants', 'sizeCharts'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('material', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->orderedForDisplay()
            ->get();

        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories', 'search', 'categoryId'));
    }

    public function create(): View
    {
        $nextSortOrder = ((int) Product::max('sort_order')) + 1;
        $product = new Product(['stock' => 0, 'is_featured' => false, 'sort_order' => $nextSortOrder]);
        $categories = Category::orderBy('name')->get();
        $sizes = Size::whereNotIn('code', ['P_LENGTH', 'L_WIDTH'])->orderBy('sort_order')->get();
        $selectedSizeIds = $sizes->pluck('id')->all();

        return view('admin.products.form', compact('product', 'categories', 'sizes', 'selectedSizeIds'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        $product = DB::transaction(function () use ($request, $validated): Product {
            $product = Product::create([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => $validated['slug'] ?: Str::slug($validated['name']),
                'material' => $validated['material'] ?? null,
                'price' => $validated['price'],
                'stock' => $validated['stock'],
                'is_featured' => $request->boolean('is_featured'),
                'sort_order' => (int) ($validated['sort_order'] ?? (((int) Product::max('sort_order')) + 1)),
                'description' => $validated['description'] ?? null,
            ]);

            $this->syncRelatedData($request, $product);

            return $product;
        });

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('success', "Produk \"{$product->name}\" berhasil ditambahkan.");
    }

    public function edit(Product $product): View
    {
        $product->load(['images', 'sizes', 'variants', 'motifs', 'sizeCharts']);
        $categories = Category::orderBy('name')->get();
        $sizes = Size::whereNotIn('code', ['P_LENGTH', 'L_WIDTH'])->orderBy('sort_order')->get();
        $selectedSizeIds = $product->sizes->pluck('id')->all();

        return view('admin.products.form', compact('product', 'categories', 'sizes', 'selectedSizeIds'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, $product);

        DB::transaction(function () use ($request, $product, $validated): void {
            $product->update([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => $validated['slug'] ?: Str::slug($validated['name']),
                'material' => $validated['material'] ?? null,
                'price' => $validated['price'],
                'stock' => $validated['stock'],
                'is_featured' => $request->boolean('is_featured'),
                'sort_order' => (int) ($validated['sort_order'] ?? $product->sort_order ?? 100),
                'description' => $validated['description'] ?? null,
            ]);

            $this->syncRelatedData($request, $product);
        });

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('success', "Produk \"{$product->name}\" berhasil diperbarui.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        if (OrderItem::where('product_id', $product->id)->exists()) {
            return back()->with('error', "Produk \"{$product->name}\" tidak dapat dihapus karena sudah tercatat pada pesanan.");
        }

        $name = $product->name;
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', "Produk \"{$name}\" berhasil dihapus.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProduct(Request $request, ?Product $product = null): array
    {
        $slugInput = trim((string) $request->input('slug', ''));
        if ($slugInput === '' && $request->filled('name')) {
            $request->merge(['slug' => Str::slug((string) $request->input('name'))]);
        }

        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:180'],
            'slug' => [
                'required',
                'string',
                'max:190',
                Rule::unique('products', 'slug')->ignore($product?->id),
            ],
            'material' => ['nullable', 'string', 'max:160'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'sort_order' => ['nullable', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'size_ids' => ['nullable', 'array'],
            'size_ids.*' => ['integer', 'exists:sizes,id'],
            'new_images' => ['nullable', 'array'],
            'new_images.*' => ['image', 'max:5120'],
            'new_images_alt' => ['nullable', 'array'],
            'new_images_alt.*' => ['nullable', 'string', 'max:180'],
        ]);
    }

    private function syncRelatedData(Request $request, Product $product): void
    {
        $sizeIds = collect($request->input('size_ids', []))
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $syncSizes = [];
        foreach ($sizeIds as $sizeId) {
            $syncSizes[$sizeId] = ['stock' => 10];
        }
        $product->sizes()->sync($syncSizes);

        $deleteIds = collect($request->input('delete_image_ids', []))
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->all();

        if (! empty($deleteIds)) {
            $toDelete = $product->images()->whereIn('id', $deleteIds)->get();
            foreach ($toDelete as $img) {
                $oldPath = $img->image_url;
                $img->delete();
                if (
                    $oldPath
                    && ! str_starts_with($oldPath, 'http')
                    && ! str_starts_with($oldPath, '/')
                    && ProductImage::where('image_url', $oldPath)->doesntExist()
                    && Category::where('image_url', $oldPath)->doesntExist()
                ) {
                    Storage::disk('public')->delete($oldPath);
                }
            }
        }

        foreach ($request->input('existing_images', []) as $imageId => $meta) {
            $product->images()
                ->where('id', (int) $imageId)
                ->update([
                    'alt_text' => trim((string) ($meta['alt_text'] ?? '')) ?: null,
                    'sort_order' => max(0, (int) ($meta['sort_order'] ?? 1)),
                ]);
        }

        if ($request->hasFile('new_images')) {
            $nextSort = ((int) $product->images()->max('sort_order')) + 1;
            $alts = $request->input('new_images_alt', []);
            foreach ($request->file('new_images') as $idx => $file) {
                if (! $file || ! $file->isValid()) {
                    continue;
                }
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_url' => $path,
                    'alt_text' => trim((string) ($alts[$idx] ?? '')) ?: $product->name,
                    'sort_order' => $nextSort++,
                ]);
            }
        }

        $product->variants()->delete();
        foreach ($request->input('variants', []) as $variant) {
            $type = trim((string) ($variant['variant_type'] ?? ''));
            $name = trim((string) ($variant['variant_name'] ?? ''));
            if ($type === '' || $name === '') {
                continue;
            }
            ProductVariant::create([
                'product_id' => $product->id,
                'variant_type' => Str::limit($type, 30, ''),
                'variant_name' => Str::limit($name, 100, ''),
                'stock' => max(0, (int) ($variant['stock'] ?? 0)),
                'extra_price' => max(0, (float) ($variant['extra_price'] ?? 0)),
            ]);
        }

        $product->motifs()->delete();
        foreach ($request->input('motifs', []) as $motif) {
            $name = trim((string) ($motif['name'] ?? ''));
            if ($name === '') {
                continue;
            }
            Motif::create([
                'product_id' => $product->id,
                'name' => Str::limit($name, 100, ''),
                'stock' => max(0, (int) ($motif['stock'] ?? 0)),
            ]);
        }

        $product->sizeCharts()->delete();
        $chartSort = 1;
        foreach ($request->input('size_charts', []) as $chart) {
            $label = trim((string) ($chart['label'] ?? ''));
            if ($label === '') {
                continue;
            }
            $toNullableFloat = fn ($val) => ($val === null || $val === '') ? null : (float) $val;

            ProductSizeChart::create([
                'product_id' => $product->id,
                'cutting' => trim((string) ($chart['cutting'] ?? '')) ?: null,
                'label' => Str::limit($label, 80, ''),
                'length_cm' => $toNullableFloat($chart['length_cm'] ?? null),
                'width_cm' => $toNullableFloat($chart['width_cm'] ?? null),
                'shoulder_cm' => $toNullableFloat($chart['shoulder_cm'] ?? null),
                'sleeve_cm' => $toNullableFloat($chart['sleeve_cm'] ?? null),
                'notes' => trim((string) ($chart['notes'] ?? '')) ?: null,
                'sort_order' => (int) (($chart['sort_order'] ?? '') !== '' ? $chart['sort_order'] : $chartSort),
            ]);
            $chartSort++;
        }
    }
}
