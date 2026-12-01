@extends('layouts.app')

@section('title', 'Lacak Pesanan')

@section('content')
<main class="max-w-3xl mx-auto px-6 py-12">
    <h1 class="serif text-4xl font-bold mb-6">Lacak Pesanan</h1>

    <form action="{{ route('track') }}" method="GET" class="flex gap-3 mb-8">
        <input type="text" name="order" value="{{ $orderNumber }}" placeholder="Masukkan Nomor Pesanan (mis. TW-...)" required class="flex-1 border border-gray-300 bg-white px-4 py-3 text-sm">
        <button type="submit" class="px-6 py-3 bg-[#101b35] text-white text-sm uppercase tracking-wider font-semibold">Cari</button>
    </form>

    @if($orderNumber && !$order)
        <div class="bg-red-50 border border-red-200 text-red-700 p-4 text-sm">
            Pesanan dengan nomor <strong>{{ $orderNumber }}</strong> tidak ditemukan.
        </div>
    @elseif($order)
        <div class="bg-white border border-gray-200 p-6 space-y-4">
            <div class="flex flex-wrap justify-between gap-4 border-b border-gray-200 pb-4">
                <div>
                    <p class="text-xs text-gray-500 uppercase">No. Pesanan</p>
                    <p class="text-lg font-bold">{{ $order->order_number }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase">Status Pembayaran</p>
                    <p class="font-semibold">{{ $order->payment_status }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase">Status Produksi</p>
                    <p class="font-semibold">{{ $order->production_status }}</p>
                </div>
            </div>

            <div>
                <h2 class="text-xs uppercase tracking-wider font-semibold text-gray-500 mb-2">Item</h2>
                <ul class="space-y-2 text-sm">
                    @foreach($order->items as $item)
                        <li class="flex justify-between">
                            <span>{{ $item->product_name }} ({{ $item->selected_size_name }}) &times; {{ $item->quantity }}</span>
                            <span>Rp {{ number_format((float)$item->unit_price * $item->quantity, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="border-t border-gray-200 pt-4 flex justify-between items-center">
                <strong>Total: Rp {{ number_format((float)$order->total, 0, ',', '.') }}</strong>
                @if($order->payment_status === 'waiting_payment')
                    <a href="{{ route('payment.proof', $order->order_number) }}" class="px-4 py-2 bg-[#c8a96b] text-white text-xs uppercase tracking-wider font-semibold">Upload Bukti Bayar</a>
                @endif
            </div>
        </div>
    @endif
</main>
@endsection
