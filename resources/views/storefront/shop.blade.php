@extends('layouts.app')

@section('title', 'Koleksi')

@section('content')
<main class="max-w-6xl mx-auto px-6 py-12">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <p class="text-xs uppercase tracking-widest text-[#c8a96b] font-semibold">TRIWEAR CATALOG</p>
            <h1 class="serif text-4xl font-bold mt-1">Semua Koleksi</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('shop') }}" class="px-4 py-2 text-sm border {{ !$activeCategory ? 'bg-[#101b35] text-white border-[#101b35]' : 'bg-white border-gray-200' }}">Semua</a>
            @foreach($categories as $cat)
                <a href="{{ route('shop', ['category' => $cat->slug]) }}" class="px-4 py-2 text-sm border {{ $activeCategory === $cat->slug ? 'bg-[#101b35] text-white border-[#101b35]' : 'bg-white border-gray-200' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($products as $p)
            @php
                $img = $p->slug === 'varsity-triwear-26'
                    ? asset('assets/images/hmp-ugm-work-jacket.png')
                    : ($p->images->first()?->image_url ?? '');
            @endphp
            <article class="bg-white border border-gray-200 overflow-hidden flex flex-col">
                <a href="{{ route('product', $p->slug) }}" class="block aspect-[4/5] bg-gray-100 overflow-hidden">
                    @if($img)
                        <img src="{{ $img }}" alt="{{ $p->name }}" class="w-full h-full object-cover hover:scale-105 transition">
                    @endif
                </a>
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <p class="text-xs uppercase tracking-wider text-gray-500">{{ $p->category?->name }}</p>
                        <h2 class="serif text-xl font-bold mt-1">{{ $p->name }}</h2>
                    </div>
                    <div class="mt-4 flex items-center justify-between">
                        <strong class="text-base">Rp {{ number_format((float)$p->price, 0, ',', '.') }}</strong>
                        <a href="{{ route('product', $p->slug) }}" class="px-3 py-1.5 bg-[#101b35] text-white text-xs uppercase tracking-wider">Detail</a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</main>
@endsection
