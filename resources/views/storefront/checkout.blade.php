@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<main class="max-w-4xl mx-auto px-6 py-12">
    <h1 class="serif text-4xl font-bold mb-8">Checkout</h1>

    <div class="grid grid-cols-1 md:grid-cols-5 gap-8">
        <form action="{{ route('checkout.process') }}" method="POST" class="md:col-span-3 bg-white border border-gray-200 p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs uppercase tracking-wider font-semibold mb-1">Nama Lengkap</label>
                <input type="text" name="full_name" value="{{ old('full_name') }}" required class="w-full border border-gray-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider font-semibold mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full border border-gray-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider font-semibold mb-1">No. WhatsApp</label>
                <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" required class="w-full border border-gray-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider font-semibold mb-1">Alamat Lengkap</label>
                <textarea name="address" rows="3" required class="w-full border border-gray-300 px-3 py-2 text-sm">{{ old('address') }}</textarea>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider font-semibold mb-1">Catatan (Opsional)</label>
                <textarea name="customer_note" rows="2" class="w-full border border-gray-300 px-3 py-2 text-sm">{{ old('customer_note') }}</textarea>
            </div>
            <button type="submit" class="w-full py-3 bg-[#101b35] hover:bg-[#c8a96b] text-white font-semibold text-sm uppercase tracking-wider">
                Buat Pesanan
            </button>
        </form>

        <div class="md:col-span-2 bg-white border border-gray-200 p-6 h-fit">
            <h2 class="text-sm uppercase tracking-wider font-semibold mb-4">Ringkasan Pesanan</h2>
            <div class="space-y-3 text-sm">
                @foreach($cart as $item)
                    <div class="flex justify-between">
                        <span>{{ $item['name'] }} ({{ $item['size_name'] }}) &times; {{ $item['quantity'] }}</span>
                        <span>Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
            <div class="border-t border-gray-200 mt-4 pt-4 flex justify-between font-bold text-base">
                <span>Total</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</main>
@endsection
