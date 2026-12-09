@extends('layouts.app')

@section('title', 'Custom Order')

@section('content')
<main class="tw-page-wrap">
    <section class="tw-page-banner tw-reveal" aria-labelledby="custom-page-title">
        <h1 id="custom-page-title">Custom <span class="tw-accent-text">Apparel</span> Order</h1>
        <p>Konsultasikan kebutuhan jaket himpunan, batik angkatan, kaos acara, atau kemeja korsa organisasimu langsung dengan tim kami.</p>
    </section>

    @php
        $customOptions = [
            [
                'key' => 'jaket',
                'label' => 'Custom Jaket',
                'desc' => 'Jaket kerja, varsity, atau outerwear organisasi dengan pilihan bahan dan bordir.',
                'image' => asset('assets/images/hmp-ugm-work-jacket.png') . '?v=' . filemtime(public_path('assets/images/hmp-ugm-work-jacket.png')),
            ],
            [
                'key' => 'batik',
                'label' => 'Custom Batik',
                'desc' => 'Batik angkatan atau himpunan dengan motif dan potongan sesuai kebutuhan.',
                'image' => asset('assets/images/batik-couple.png'),
            ],
            [
                'key' => 'kaos',
                'label' => 'Custom Kaos',
                'desc' => 'Kaos kepanitiaan atau harian dengan sablon dan pilihan gramasi bahan.',
                'image' => asset('assets/images/custom-apparel.png'),
            ],
            [
                'key' => 'korsa',
                'label' => 'Custom Kemeja Korsa',
                'desc' => 'Kemeja korsa atau PDH organisasi dengan pilihan bahan drill, warna, dan bordir komputer.',
                'image' => asset('assets/images/baju-korsa-studio.jpg') . '?v=' . filemtime(public_path('assets/images/baju-korsa-studio.jpg')),
            ],
        ];
    @endphp

    <div class="tw-catalog-grid tw-catalog-grid--four">
        @foreach($customOptions as $idx => $opt)
            @php
                $msg = "Halo Admin MBAUNIFORM! Saya ingin konsultasi {$opt['label']}.";
                $wa = 'https://wa.me/' . rawurlencode($whatsappNumber) . '?text=' . rawurlencode($msg);
            @endphp
            <article class="tw-catalog-card">
                <a href="{{ $wa }}" target="_blank" rel="noopener" class="tw-catalog-media">
                    <img
                        src="{{ $opt['image'] }}"
                        alt="{{ $opt['label'] }}"
                        width="640"
                        height="672"
                        @if($idx === 0) fetchpriority="high" @else loading="lazy" @endif
                    >
                </a>
                <div class="tw-catalog-body">
                    <div>
                        <p class="tw-catalog-cat">Custom Organisasi</p>
                        <h2 class="tw-catalog-title">{{ $opt['label'] }}</h2>
                        <p class="tw-catalog-desc">{{ $opt['desc'] }}</p>
                    </div>
                    <div class="tw-catalog-foot">
                        <span style="font-size:0.85rem;font-weight:600;color:var(--tw-muted);">Konsultasi Gratis</span>
                        <a href="{{ $wa }}" target="_blank" rel="noopener" class="tw-btn-sm">Chat WhatsApp</a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</main>
@endsection
