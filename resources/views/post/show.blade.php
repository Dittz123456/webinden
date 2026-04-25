<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="{{ asset('output.css') }}" rel="stylesheet" />
    <link href="{{ asset('main.css') }}" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <title>{{ $post->judul }} - WEB Galeri Sejarah Indonesia</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background: #F9F9FC; }

        .navbar {
            max-width: 1280px;
            margin: 20px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            border-radius: 50px;
            padding: 10px 12px 10px 20px;
            box-shadow: 0 2px 16px rgba(0,0,0,0.06);
        }

        .nav-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .nav-flag {
            width: 34px; height: 34px; border-radius: 8px;
            overflow: hidden; display: flex; flex-direction: column;
            border: 1px solid #eee; flex-shrink: 0;
        }
        .nav-flag-red { flex: 1; background: #CC0001; }
        .nav-flag-white { flex: 1; background: #fff; }
        .nav-logo-text { font-weight: 700; font-size: 14px; color: #1A1D26; display: block; }
        .nav-logo-sub { font-size: 10px; color: #A3A6AE; letter-spacing: 1px; }

        .nav-links { display: flex; align-items: center; gap: 6px; }
        .nav-link {
            padding: 8px 16px; font-size: 13px; font-weight: 600;
            color: #6B7280; text-decoration: none; border-radius: 50px;
            transition: all 0.2s;
        }
        .nav-link:hover { background: #F3F4F6; color: #1A1D26; }
        .nav-cta {
            padding: 10px 20px; background: #CC0001; color: white;
            font-size: 13px; font-weight: 700; border-radius: 50px;
            text-decoration: none; transition: all 0.2s;
        }
        .nav-cta:hover { background: #A30001; }

        /* HERO IMAGE */
        .hero-image { max-width: 1280px; margin: 40px auto; padding: 0 24px; }
        .hero-image-inner {
            position: relative; border-radius: 24px;
            overflow: hidden; height: 500px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        }
        .hero-image-inner img {
            width: 100%; height: 100%; object-fit: cover;
            transition: transform 8s ease;
        }
        .hero-image-inner:hover img { transform: scale(1.05); }
        .hero-image-overlay {
            position: absolute; inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.3) 50%, transparent 100%);
        }
        .hero-image-content {
            position: absolute; bottom: 0; left: 0; right: 0;
            padding: 40px 48px;
        }
        .hero-badge {
            display: inline-block; background: #CC0001; color: white;
            font-size: 11px; font-weight: 700; padding: 6px 14px;
            border-radius: 50px; letter-spacing: 1px;
            text-transform: uppercase; margin-bottom: 16px;
        }
        .hero-title {
            font-size: 38px; font-weight: 800; color: white;
            line-height: 1.2; margin-bottom: 16px;
        }
        .hero-meta { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }
        .hero-meta-item {
            display: flex; align-items: center; gap: 6px;
            font-size: 13px; font-weight: 600;
            color: rgba(255,255,255,0.75);
            background: rgba(255,255,255,0.1);
            padding: 6px 14px; border-radius: 50px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.15);
        }

        /* CONTENT AREA */
        .content-area { max-width: 900px; margin: 0 auto; padding: 0 24px 80px; }

        /* ISI ARTIKEL */
        .article-body {
            background: white;
            border-radius: 24px;
            padding: 48px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            border-top: 4px solid #CC0001;
        }
        .article-body p {
            font-size: 15px;
            line-height: 1.9;
            color: #374151;
            margin-bottom: 20px;
            text-align: justify;
            hyphens: auto;
        }
        /* Kalau konten tidak punya tag p, wrap otomatis */
        .article-content {
            font-size: 15px;
            line-height: 1.9;
            color: #374151;
            text-align: justify;
            hyphens: auto;
            columns: 1;
        }
        .article-body h2, .article-body h3 {
            font-weight: 700; color: #1A1D26;
            margin: 28px 0 12px; font-size: 20px;
        }

        /* FOTO GRID */
        .foto-section { margin-top: 40px; }
        .foto-section-title {
            font-size: 20px; font-weight: 700; color: #1A1D26;
            margin-bottom: 20px;
            display: flex; align-items: center; gap: 10px;
        }
        .foto-section-title::before {
            content: ''; width: 5px; height: 24px;
            background: #CC0001; border-radius: 3px; display: block;
        }
        .foto-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }
        .foto-item {
            border-radius: 16px; overflow: hidden; height: 220px;
            cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: all 0.3s; position: relative;
        }
        .foto-item:hover { transform: translateY(-6px); box-shadow: 0 12px 30px rgba(0,0,0,0.15); }
        .foto-item img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; }
        .foto-item:hover img { transform: scale(1.1); }
        .foto-item-overlay {
            position: absolute; inset: 0;
            background: rgba(204,0,1,0.6);
            display: flex; align-items: center; justify-content: center;
            opacity: 0; transition: opacity 0.3s;
        }
        .foto-item:hover .foto-item-overlay { opacity: 1; }
        .foto-item-overlay svg { color: white; }

        /* LIGHTBOX */
        .lightbox {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,0.95); z-index: 9999;
            align-items: center; justify-content: center;
        }
        .lightbox.active { display: flex; }
        .lightbox img { max-width: 90%; max-height: 85vh; object-fit: contain; border-radius: 12px; }
        .lightbox-close {
            position: absolute; top: 24px; right: 24px;
            width: 44px; height: 44px; border-radius: 50%;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            color: white; font-size: 20px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: all 0.3s;
        }
        .lightbox-close:hover { background: #CC0001; }

        /* FOOTER */
        footer { border-top: 1px solid #EEF0F7; background: white; }
        .footer-inner {
            max-width: 1280px; margin: 0 auto; padding: 24px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .footer-logo { display: flex; align-items: center; gap: 8px; }
        .footer-flag {
            width: 26px; height: 26px; border-radius: 6px;
            overflow: hidden; display: flex; flex-direction: column; border: 1px solid #eee;
        }
        .footer-flag-red { flex: 1; background: #CC0001; }
        .footer-flag-white { flex: 1; background: #fff; }

        @media (max-width: 768px) {
            .hero-title { font-size: 24px; }
            .foto-grid { grid-template-columns: repeat(2, 1fr); }
            .article-body { padding: 24px; }
            .hero-image-content { padding: 24px; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="{{ route('beranda') }}" class="nav-logo">
            <div class="nav-flag">
                <div class="nav-flag-red"></div>
                <div class="nav-flag-white"></div>
            </div>
            <div>
                <span class="nav-logo-text">WEB Galeri Sejarah Indonesia</span>
                <span class="nav-logo-sub">DOKUMENTASI KEMERDEKAAN</span>
            </div>
        </a>
        <div class="nav-links">
            <a href="{{ route('beranda') }}" class="nav-link">← Kembali</a>
        </div>
    </nav>

    @php
        $galery = App\Models\Galery::where('kategori_id', $post->kategori_id)
                    ->whereHas('fotos')
                    ->with('fotos')
                    ->first();
        $fotos = $galery ? $galery->fotos : collect();
    @endphp

    <!-- HERO IMAGE -->
    @if($post->gambar || $fotos->isNotEmpty())
    <div class="hero-image">
        <div class="hero-image-inner">
            @if($post->gambar)
                <img src="{{ asset('storage/' . $post->gambar) }}" alt="{{ $post->judul }}" />
            @elseif($fotos->isNotEmpty())
                <img src="{{ asset('storage/' . $fotos->first()->gambar) }}" alt="{{ $post->judul }}" />
            @endif
            <div class="hero-image-overlay"></div>
            <div class="hero-image-content">
                <span class="hero-badge">{{ strtoupper($post->kategori->nama ?? 'SEJARAH') }}</span>
                <h1 class="hero-title">{{ $post->judul }}</h1>
                <div class="hero-meta">
                    <div class="hero-meta-item">📅 {{ $post->created_at->translatedFormat('d F, Y') }}</div>
                    <div class="hero-meta-item">✍️ {{ $post->user->name ?? 'Admin' }}</div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- CONTENT -->
    <div class="content-area">

        <!-- ISI ARTIKEL -->
        <div class="article-body">
            @php
                // Otomatis rapikan teks jadi paragraf kalau tidak ada tag HTML
                $isi = $post->isi;
                if (!str_contains($isi, '<p>') && !str_contains($isi, '<br>')) {
                    // Pisahkan berdasarkan titik dan buat paragraf
                    $kalimat = preg_split('/(?<=[.!?])\s+(?=[A-Z])/', $isi);
                    $chunks = array_chunk($kalimat, 3);
                    $isi = '';
                    foreach ($chunks as $chunk) {
                        $isi .= '<p>' . implode(' ', $chunk) . '</p>';
                    }
                }
            @endphp
            <div class="article-content">{!! $isi !!}</div>
        </div>

        <!-- FOTO DOKUMENTASI -->
        @if($fotos->count() > 0)
        <div class="foto-section">
            <h2 class="foto-section-title">Foto Dokumentasi ({{ $fotos->count() }})</h2>
            <div class="foto-grid">
                @foreach($fotos as $foto)
                <div class="foto-item" onclick="bukaLightbox('{{ asset('storage/' . $foto->gambar) }}')">
                    <img src="{{ asset('storage/' . $foto->gambar) }}" alt="{{ $post->judul }}" loading="lazy" />
                    <div class="foto-item-overlay">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>

    <!-- FOOTER -->
    <footer>
        <div class="footer-inner">
            <div class="footer-logo">
                <div class="footer-flag">
                    <div class="footer-flag-red"></div>
                    <div class="footer-flag-white"></div>
                </div>
                <span style="font-weight: 600; font-size: 12px; color: #A3A6AE;">WEB Galeri Sejarah Indonesia</span>
            </div>
            <p style="font-size: 12px; color: #A3A6AE;">&copy; {{ date('Y') }} · Uji Kompetensi Keahlian PPLG</p>
        </div>
    </footer>

    <!-- LIGHTBOX -->
    <div class="lightbox" id="lightbox" onclick="tutupLightbox()">
        <button class="lightbox-close" onclick="tutupLightbox()">✕</button>
        <img id="lightbox-img" src="" alt="Preview" onclick="event.stopPropagation()" />
    </div>

    <script>
        function bukaLightbox(src) {
            document.getElementById('lightbox-img').src = src;
            document.getElementById('lightbox').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        function tutupLightbox() {
            document.getElementById('lightbox').classList.remove('active');
            document.body.style.overflow = '';
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') tutupLightbox();
        });
    </script>

</body>
</html>
