<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $qris->bank_name }} · {{ $qris->account_name }} | MBAUNIFORM</title>
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $qris->bank_name }} — {{ $qris->account_name }} | MBAUNIFORM">
    <meta property="og:description" content="Scan atau unduh kode QRIS resmi MBAUNIFORM untuk menyelesaikan pembayaran pesanan kamu.">
    @if($qris->qris_image_url)
        <meta property="og:image" content="{{ $qris->qris_image_url }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..800;1,9..40,400..700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f6f4ef;
            --surface: #ffffff;
            --ink: #141414;
            --muted: #66635c;
            --border: #e5e1d8;
            --accent: #ff671a;
            --accent-hover: #e55710;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'DM Sans', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--ink);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 16px;
        }
        .qris-card {
            width: 100%;
            max-width: 440px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 12px 32px rgba(20, 20, 20, 0.06);
        }
        .qris-brand {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-bottom: 16px;
            margin-bottom: 18px;
            border-bottom: 1px solid var(--border);
        }
        .qris-brand-left {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            letter-spacing: 0.02em;
            font-size: 0.95rem;
        }
        .qris-pill {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            background: #fff3eb;
            color: #c2410c;
            border: 1px solid #fed7aa;
        }
        .qris-pill--muted {
            background: #f1efe9;
            color: var(--muted);
            border-color: var(--border);
        }
        .qris-meta {
            text-align: center;
            margin-bottom: 16px;
        }
        .qris-meta h1 {
            margin: 0 0 4px;
            font-size: 1.25rem;
            line-height: 1.25;
        }
        .qris-meta p {
            margin: 0;
            font-size: 0.9rem;
            color: var(--muted);
        }
        .qris-nmid {
            margin-top: 6px;
            font-size: 0.8rem;
            font-variant-numeric: tabular-nums;
            color: var(--muted);
        }
        .qris-frame {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
        }
        .qris-frame img {
            width: 100%;
            max-width: 320px;
            height: auto;
            display: block;
            border-radius: 8px;
        }
        .qris-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 18px;
        }
        .qris-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 46px;
            padding: 0 18px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.92rem;
            text-decoration: none;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }
        .qris-btn--primary {
            background: var(--accent);
            color: #ffffff;
        }
        .qris-btn--primary:hover {
            background: var(--accent-hover);
        }
        .qris-btn--outline {
            background: var(--surface);
            color: var(--ink);
            border: 1px solid #d4d0c7;
        }
        .qris-btn--outline:hover {
            background: var(--bg);
        }
        .qris-steps {
            margin: 0;
            padding: 14px 16px 14px 32px;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            font-size: 0.84rem;
            color: var(--muted);
            line-height: 1.55;
        }
        .qris-steps li + li {
            margin-top: 4px;
        }
    </style>
</head>
<body>
<main class="qris-card">
    <div class="qris-brand">
        <span class="qris-brand-left">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <rect width="24" height="24" rx="6" fill="#141414"/>
                <path d="M6.5 16.5V7.5L12 13L17.5 7.5V16.5" stroke="#ffffff" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>MBAUNIFORM</span>
        </span>
        @if($qris->is_active)
            <span class="qris-pill">Pembayaran QRIS</span>
        @else
            <span class="qris-pill qris-pill--muted">Nonaktif (Preview Admin)</span>
        @endif
    </div>

    <div class="qris-meta">
        <h1>{{ $qris->bank_name }}</h1>
        <p>a.n. {{ $qris->account_name }}</p>
        @if(filled($qris->account_number))
            <div class="qris-nmid">NMID: {{ $qris->account_number }}</div>
        @endif
    </div>

    @if($qris->qris_image_url)
        <div class="qris-frame">
            <img src="{{ $qris->qris_image_url }}" alt="QRIS {{ $qris->bank_name }} - {{ $qris->account_name }}">
        </div>

        <div class="qris-actions">
            <a href="{{ $qris->qris_image_url }}" download="{{ $qris->qrisDownloadFilename() }}" class="qris-btn qris-btn--primary">
                Simpan / Unduh Gambar QRIS
            </a>
            <a href="{{ $qris->qris_image_url }}" target="_blank" rel="noopener" class="qris-btn qris-btn--outline">
                Buka Gambar Ukuran Penuh
            </a>
        </div>
    @endif

    <ol class="qris-steps">
        <li>Simpan gambar QRIS di atas atau scan langsung dari layar lain.</li>
        <li>Buka aplikasi m-banking / e-wallet (BCA, Livin', GoPay, OVO, DANA, ShopeePay, dll.) lalu pilih <strong>Scan QRIS</strong>.</li>
        <li>Masukkan nominal sesuai tagihan, selesaikan pembayaran, lalu kirim bukti bayar ke WhatsApp Admin MBAUNIFORM.</li>
    </ol>
</main>
</body>
</html>
