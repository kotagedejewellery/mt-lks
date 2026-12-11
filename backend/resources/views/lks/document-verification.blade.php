<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Dokumen LKS</title>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { color-scheme: light; --paper: #f5f7fb; --surface: #ffffff; --ink: #1f2a55; --ink-soft: #4f5a7a; --ink-faint: #5d6886; --line: #dce1ec; --line-dark: #c3cadb; --accent-pale: #e8ecf7; --shadow: 0 18px 48px rgba(31, 42, 85, .1); --font-ui: "Public Sans", system-ui, -apple-system, "Segoe UI", sans-serif; }
        * { box-sizing: border-box; }
        html, body { overflow-x: clip; }
        body { align-items: center; background: var(--paper); color: var(--ink); display: flex; font-family: var(--font-ui); justify-content: center; margin: 0; min-height: 100vh; padding: 24px; }
        main { background: var(--surface); border: 1px solid var(--line-dark); border-radius: 16px; box-shadow: var(--shadow); max-width: 440px; padding: 34px 28px; text-align: center; width: 100%; }
        .mark { align-items: center; background: var(--accent-pale); border-radius: 999px; color: var(--ink); display: inline-flex; height: 72px; justify-content: center; width: 72px; }
        .mark svg { width: 34px; height: 34px; fill: none; stroke: currentColor; stroke-width: 2.4; stroke-linecap: round; stroke-linejoin: round; }
        h1 { font-family: inherit; font-size: 27px; letter-spacing: -.02em; line-height: 1.15; margin: 20px 0 8px; text-wrap: balance; }
        p { color: var(--ink-soft); line-height: 1.55; margin: 0; }
        .code { border-top: 1px solid var(--line); margin-top: 24px; padding-top: 18px; }
        .code strong { color: var(--ink); display: block; font-size: 18px; font-variant-numeric: tabular-nums; letter-spacing: .02em; margin: 4px 0; }
        small { color: var(--ink-faint); display: block; margin-top: 12px; }
    </style>
</head>
<body>
    <main>
        <div class="mark" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m5 12 4.2 4.2L19 6.5"/></svg></div>
        @if($summary ?? false)
            <h1>Rekap diterbitkan oleh sistem</h1>
            <p>{{ $verification->report_title }}, {{ $verification->period->name }}</p>
            <p>QR ini menunjukkan penerbitan, bukan keutuhan isi atau tanda tangan elektronik.</p>
            @if($hasNewer === null)
                <p>Riwayat penerbitan untuk dokumen ini belum dapat dibandingkan.</p>
            @elseif($hasNewer)
                <p>Ada rekap sejenis yang diterbitkan setelah dokumen ini. Hubungi Admin untuk dokumen terbaru.</p>
            @else
                <p>Belum ada rekap sejenis yang diterbitkan setelah dokumen ini. Data mungkin telah berubah.</p>
            @endif
        @else
            <h1>Dokumen ini Resmi &amp; Sah</h1>
            <p>Dokumen LKS ini diterbitkan oleh sistem dan telah terverifikasi.</p>
        @endif
        <div class="code"><p>Kode verifikasi</p><strong>{{ $verification->document_code }}</strong></div>
        <small>Diterbitkan {{ $verification->issued_at->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j F Y, H:i') }} WIB</small>
    </main>
</body>
</html>
