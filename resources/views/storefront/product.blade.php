@extends('layouts.app')

@section('title', $product->name)

@section('content')
<main class="max-w-6xl mx-auto px-6 py-12">
    <a href="{{ route('shop') }}" class="text-sm text-gray-500 hover:text-[#101b35]">&larr; Kembali ke Koleksi</a>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mt-6">
        <div class="space-y-4">
            @php
                $mainImg = $product->slug === 'varsity-triwear-26'
                    ? asset('assets/images/hmp-ugm-work-jacket.png')
                    : ($product->images->first()?->image_url ?? '');
            @endphp
            @if($mainImg)
                <img src="{{ $mainImg }}" alt="{{ $product->name }}" class="w-full aspect-[4/5] object-cover bg-white border border-gray-200">
            @endif
            @if($product->images->count() > 1)
                <div class="grid grid-cols-4 gap-3">
                    @foreach($product->images as $img)
                        <img src="{{ $img->image_url }}" alt="{{ $img->alt_text }}" class="w-full aspect-square object-cover border border-gray-200">
                    @endforeach
                </div>
            @endif
        </div>

        <div class="bg-white p-8 border border-gray-200">
            <p class="text-xs uppercase tracking-widest text-[#c8a96b] font-semibold">{{ $product->category?->name }}</p>
            <h1 class="serif text-3xl font-bold mt-1">{{ $product->name }}</h1>
            <p class="text-2xl font-bold mt-3">Rp {{ number_format((float)$product->price, 0, ',', '.') }}</p>

            @if($product->material)
                <p class="text-sm text-gray-600 mt-4"><strong>Material:</strong> {{ $product->material }}</p>
            @endif
            <p class="text-sm text-gray-700 leading-relaxed mt-3">{{ $product->description }}</p>

            <form action="{{ route('cart.add') }}" method="POST" class="mt-6 space-y-5">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                @if($product->sizes->count())
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold mb-2">Pilih Ukuran</label>
                        <select id="size-select" class="w-full border border-gray-300 px-3 py-2.5 text-sm" required>
                            @foreach($product->sizes as $sz)
                                <option value="{{ $sz->code }}" data-name="{{ $sz->display_name }}">{{ $sz->display_name }}</option>
                            @endforeach
                        </select>
                        <input type="hidden" name="size_code" id="size-code" value="{{ $product->sizes->first()->code }}">
                        <input type="hidden" name="size_name" id="size-name" value="{{ $product->sizes->first()->display_name }}">
                    </div>
                @else
                    <input type="hidden" name="size_code" value="ALL">
                    <input type="hidden" name="size_name" value="All Size">
                @endif

                @if($product->variants->count())
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold mb-2">Varian</label>
                        <select name="variant" class="w-full border border-gray-300 px-3 py-2.5 text-sm">
                            @foreach($product->variants as $v)
                                <option value="{{ $v->variant_name }}">{{ $v->variant_name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                @if($product->motifs->count())
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold mb-2">Motif</label>
                        <select name="motif" class="w-full border border-gray-300 px-3 py-2.5 text-sm">
                            @foreach($product->motifs as $m)
                                <option value="{{ $m->name }}">{{ $m->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div>
                    <label class="block text-xs uppercase tracking-wider font-semibold mb-2">Jumlah</label>
                    <input type="number" name="quantity" value="1" min="1" max="100" class="w-28 border border-gray-300 px-3 py-2 text-sm">
                </div>

                <button type="submit" class="w-full py-3.5 bg-[#101b35] hover:bg-[#c8a96b] text-white font-semibold text-sm uppercase tracking-wider transition">
                    Tambah ke Keranjang
                </button>
            </form>

            @if($product->sizeCharts->count())
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <h3 class="text-xs uppercase tracking-wider font-semibold mb-3">Size Chart (cm)</h3>
                    <table class="w-full text-sm border border-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="p-2 text-left border-b">Size</th>
                                <th class="p-2 text-left border-b">Panjang</th>
                                <th class="p-2 text-left border-b">Lebar</th>
                                <th class="p-2 text-left border-b">Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($product->sizeCharts as $row)
                                <tr class="border-b">
                                    <td class="p-2 font-medium">{{ $row->label }}</td>
                                    <td class="p-2">{{ $row->length_cm ?? '-' }}</td>
                                    <td class="p-2">{{ $row->width_cm ?? '-' }}</td>
                                    <td class="p-2 text-gray-500">{{ $row->notes }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
    const sel = document.getElementById('size-select');
    if (sel) {
        sel.addEventListener('change', () => {
            const opt = sel.options[sel.selectedIndex];
            document.getElementById('size-code').value = opt.value;
            document.getElementById('size-name').value = opt.dataset.name;
        });
    }
</script>
@endpush
