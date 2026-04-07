<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="{{ asset('output.css') }}" rel="stylesheet" />
    <link href="{{ asset('main.css') }}" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <title>{{ $post->judul }} - SMK Indonesia Digital</title>
</head>
<body class="font-[Poppins] bg-[#F9F9FC]">

    <!-- NAVBAR -->
    <nav id="Navbar" class="max-w-[1130px] mx-auto flex justify-between items-center bg-white rounded-full" style="margin-top: 20px; padding: 10px 12px 10px 20px; box-shadow: 0 2px 16px rgba(0,0,0,0.04);">
        <a href="{{ route('home') }}" class="flex items-center" style="gap: 10px;">
            <div class="flex items-center justify-center bg-[#FF6B18] text-white" style="width: 34px; height: 34px; border-radius: 8px;">
                <img src="{{ asset('assets/images/icons/courthouse.svg') }}" alt="icon" style="width: 18px; height: 18px; filter: invert(1);" />
            </div>
            <span class="font-bold" style="font-size: 14px; color: #1A1D26; letter-spacing: -0.3px;">SMK Indonesia Digital</span>
        </a>
        <div class="flex items-center" style="gap: 4px;">
            <a href="{{ route('home') }}" class="nav-link">← Kembali</a>
            @auth
            <a href="{{ url('/admin') }}" class="nav-cta">Dashboard</a>
            @else
            <a href="{{ url('/admin') }}" class="nav-cta">Login</a>
            @endauth
        </div>
    </nav>

    <!-- KONTEN POST -->
    <article class="max-w-[780px] mx-auto" style="margin-top: 48px; padding-bottom: 80px;">

        <!-- KATEGORI & JUDUL -->
        <div style="margin-bottom: 24px;">
            <span class="section-badge">{{ strtoupper($post->kategori->nama ?? 'BERITA') }}</span>
            <h1 class="font-bold" style="font-size: 32px; line-height: 1.3; color: #1A1D26; margin-top: 12px;">
                {{ $post->judul }}
            </h1>
            <p class="text-[#A3A6AE]" style="font-size: 13px; margin-top: 8px;">
                {{ $post->created_at->translatedFormat('d F, Y') }} · Oleh {{ $post->user->name ?? 'Admin' }}
            </p>
        </div>

        <!-- GAMBAR -->
        @if($post->gambar)
        <div style="margin-bottom: 32px; border-radius: 16px; overflow: hidden; height: 400px;">
            <img src="{{ asset('storage/' . $post->gambar) }}" class="w-full h-full object-cover" alt="{{ $post->judul }}" />
        </div>
        @endif

        <!-- ISI KONTEN -->
        <div class="prose" style="font-size: 15px; line-height: 1.8; color: #3D4152;">
            {!! $post->isi !!}
        </div>

    </article>

    <!-- FOOTER -->
    <footer style="margin-top: 80px; border-top: 1px solid #EEF0F7; background: white;">
        <div class="max-w-[1130px] mx-auto flex justify-between items-center" style="padding: 24px 0;">
            <span class="font-semibold text-[#A3A6AE]" style="font-size: 12px;">SMK Indonesia Digital</span>
            <p class="text-[#A3A6AE]" style="font-size: 12px;">&copy; {{ date('Y') }} · Uji Kompetensi Keahlian PPLG</p>
        </div>
    </footer>

</body>
</html>
