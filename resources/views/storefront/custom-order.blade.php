@extends('layouts.app')

@section('title', 'Custom Order')

@section('content')
<main class="max-w-3xl mx-auto px-6 py-12">
    <p class="text-xs uppercase tracking-widest text-[#c8a96b] font-semibold">FOR YOUR COLLECTIVE</p>
    <h1 class="serif text-4xl font-bold mt-1 mb-4">Custom Apparel Order</h1>
    <p class="text-gray-600 mb-8">Konsultasikan kebutuhan jaket himpunan, batik angkatan, atau kaos acara organisasimu langsung dengan tim kami.</p>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        @foreach(['jaket' => 'Custom Jaket', 'batik' => 'Custom Batik', 'kaos' => 'Custom Kaos'] as $key => $label)
            @php
                $msg = "Halo Admin TRIWEAR! Saya ingin konsultasi {$label}.";
                $wa = 'https://wa.me/' . rawurlencode($whatsappNumber) . '?text=' . rawurlencode($msg);
            @endphp
            <a href="{{ $wa }}" target="_blank" rel="noopener" class="bg-white border border-gray-200 p-6 hover:border-[#c8a96b] transition block">
                <h2 class="serif text-xl font-bold">{{ $label }}</h2>
                <p class="text-xs text-gray-500 mt-2 uppercase tracking-wider">Chat WhatsApp &rarr;</p>
            </a>
        @endforeach
    </div>
</main>
@endsection
