@extends('layouts.app')

@section('title', 'Upload Bukti Pembayaran')

@section('content')
<main class="max-w-3xl mx-auto px-6 py-12">
    <h1 class="serif text-3xl font-bold mb-2">Pembayaran Pesanan</h1>
    <p class="text-sm text-gray-600 mb-6">Nomor Pesanan: <strong class="text-[#101b35]">{{ $order->order_number }}</strong></p>

    <div class="bg-white border border-gray-200 p-6 mb-6">
        <p class="text-sm mb-2">Total Tagihan:</p>
        <p class="text-2xl font-bold text-[#101b35] mb-4">Rp {{ number_format((float)$order->total, 0, ',', '.') }}</p>

        <h2 class="text-xs uppercase tracking-wider font-semibold text-gray-500 mb-2">Rekening Tujuan</h2>
        <div class="space-y-2 text-sm">
            @foreach($banks as $bank)
                <div class="p-3 bg-gray-50 border border-gray-200">
                    <strong>{{ $bank->bank_name }}</strong> &mdash; {{ $bank->account_number }} (a.n. {{ $bank->account_name }})
                </div>
            @endforeach
        </div>
    </div>

    <form action="{{ route('payment.proof.submit', $order->order_number) }}" method="POST" enctype="multipart/form-data" class="bg-white border border-gray-200 p-6 space-y-4">
        @csrf
        <div>
            <label class="block text-xs uppercase tracking-wider font-semibold mb-1">Bank Tujuan</label>
            <select name="bank_account_id" class="w-full border border-gray-300 px-3 py-2 text-sm">
                @foreach($banks as $bank)
                    <option value="{{ $bank->id }}">{{ $bank->bank_name }} - {{ $bank->account_number }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wider font-semibold mb-1">Nominal Transfer</label>
            <input type="number" name="amount" value="{{ (int) $order->total }}" required class="w-full border border-gray-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wider font-semibold mb-1">Bukti Transfer (JPG/PNG/PDF, maks 5MB)</label>
            <input type="file" name="proof" accept=".jpg,.jpeg,.png,.pdf" required class="w-full text-sm">
        </div>
        <button type="submit" class="w-full py-3 bg-[#101b35] hover:bg-[#c8a96b] text-white font-semibold text-sm uppercase tracking-wider">
            Kirim Bukti Pembayaran
        </button>
    </form>
</main>
@endsection
