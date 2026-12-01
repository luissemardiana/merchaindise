@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
<main class="max-w-4xl mx-auto px-6 py-12">
    <h1 class="serif text-4xl font-bold mb-8">Keranjang Belanja</h1>

    @if(empty($cart))
        <div class="bg-white p-10 border border-gray-200 text-center">
            <p class="text-gray-600 mb-4">Keranjangmu masih kosong.</p>
            <a href="{{ route('shop') }}" class="inline-block px-6 py-3 bg-[#101b35] text-white text-sm uppercase tracking-wider">Lihat Koleksi</a>
        </div>
    @else
        <form action="{{ route('cart.update') }}" method="POST" class="bg-white border border-gray-200 p-6 space-y-6">
            @csrf
            <div class="divide-y divide-gray-200">
                @foreach($cart as $key => $item)
                    <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h2 class="font-semibold text-lg">{{ $item['name'] }}</h2>
                            <p class="text-sm text-gray-500">
                                Ukuran: {{ $item['size_name'] }}
                                @if(!empty($item['variant'])) &middot; {{ $item['variant'] }} @endif
                                @if(!empty($item['motif'])) &middot; {{ $item['motif'] }} @endif
                            </p>
                            <p class="text-sm font-medium mt-1">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <input type="number" name="quantities[{{ $key }}]" value="{{ $item['quantity'] }}" min="0" class="w-20 border border-gray-300 px-2.5 py-1.5 text-sm">
                            <button type="submit" formaction="{{ route('cart.remove', $key) }}" class="text-xs text-red-600 hover:underline">Hapus</button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pt-4 border-t border-gray-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-lg">
                    Total: <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="px-5 py-2.5 border border-gray-300 text-sm">Update Keranjang</button>
                    <a href="{{ route('checkout') }}" class="px-6 py-2.5 bg-[#101b35] hover:bg-[#c8a96b] text-white text-sm uppercase tracking-wider font-semibold">Checkout</a>
                </div>
            </div>
        </form>
    @endif
</main>
@endsection
