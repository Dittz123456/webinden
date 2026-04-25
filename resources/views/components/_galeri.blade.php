<!-- GALERI KEGIATAN SEKOLAH -->
<style>
    .carousel-container {
        position: relative;
        width: 100%;
        overflow: hidden;
        border-radius: 20px;
        border: 1px solid rgba(255,255,255,0.07);
    }
    .carousel-track {
        display: flex;
        transition: transform 0.6s cubic-bezier(0.77, 0, 0.175, 1);
        width: 100%;
    }
    .featured-news-card {
        min-width: 100%;
        width: 100%;
        height: 480px;
        position: relative;
        flex-shrink: 0;
        overflow: hidden;
    }
    .featured-news-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        filter: brightness(0.75);
        transition: transform 0.8s ease;
    }
    .featured-news-card:hover img {
        transform: scale(1.03);
    }
    .carousel-nav {
        position: absolute;
        bottom: 36px;
        right: 36px;
        display: flex;
        gap: 8px;
        z-index: 30;
    }
    .slider-btn {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
        backdrop-filter: blur(8px);
    }
    .slider-btn:hover {
        background: #E8632A;
        border-color: #E8632A;
    }
    .carousel-dots {
        position: absolute;
        bottom: 44px;
        left: 40px;
        display: flex;
        gap: 6px;
        z-index: 30;
    }
    .dot {
        width: 6px;
        height: 6px;
        border-radius: 999px;
        background: rgba(255,255,255,0.3);
        transition: all 0.3s;
        cursor: pointer;
    }
    .dot.active {
        width: 20px;
        background: #E8632A;
    }
    #Galeri-Sekolah { overflow: hidden; background: #0D1117; }
    #Galeri-Sekolah .max-w-7xl { overflow: hidden; }

    .section-eyebrow {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: #E8632A;
        margin-bottom: 10px;
        display: block;
    }
    .section-heading {
        font-size: 32px;
        font-weight: 800;
        color: #FFFFFF;
        line-height: 1.2;
        letter-spacing: -0.02em;
        text-shadow: 0 2px 20px rgba(0,0,0,0.3);
    }
</style>

<section id="Galeri-Sekolah" style="margin-top: 0; padding: 56px 0 48px; background: #0D1117;">

    {{-- Header --}}
    <div class="max-w-7xl mx-auto px-6 text-center" style="margin-bottom: 32px;">
        <span class="section-eyebrow">Galeri Sejarah Indonesia</span>
        <h2 class="section-heading">Dokumentasi Kegiatan<br>Sejarah Kemerdekaan</h2>
    </div>

    {{-- Carousel --}}
    <div class="max-w-7xl mx-auto px-6">
        <div class="carousel-container">
            <div class="carousel-track" id="carouselTrack">

                @php
                    $validPosts = $posts->filter(fn($p) => $p->gambar && Storage::disk('public')->exists($p->gambar));
                    $adaSlide = $validPosts->isNotEmpty();
                @endphp

                @foreach($validPosts as $post)
                    <div class="featured-news-card">
                        <img src="{{ asset('storage/' . $post->gambar) }}" alt="{{ $post->judul }}" />

                        {{-- Gradient overlay --}}
                        <div class="absolute inset-0" style="z-index:10; background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.2) 50%, transparent 100%);"></div>

                        {{-- Noise texture --}}
                        <div class="absolute inset-0" style="z-index:11; opacity:0.03; background-image: url('data:image/svg+xml,%3Csvg viewBox=\'0 0 256 256\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cfilter id=\'noise\'%3E%3CfeTurbulence type=\'fractalNoise\' baseFrequency=\'0.9\' numOctaves=\'4\' stitchTiles=\'stitch\'/%3E%3C/filter%3E%3Crect width=\'100%25\' height=\'100%25\' filter=\'url(%23noise)\'/%3E%3C/svg%3E');"></div>

                        {{-- Content --}}
                        <div class="absolute bottom-0 left-0 w-full" style="z-index:20; padding: 40px;">
                            <div style="max-width: 680px; display: flex; flex-direction: column; gap: 10px;">
                                <span style="color: #E8632A; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.15em; background: rgba(232,99,42,0.15); border: 1px solid rgba(232,99,42,0.3); padding: 3px 10px; border-radius: 999px; display: inline-block; width: fit-content;">
                                    {{ $post->kategori->nama ?? 'Galeri Sekolah' }}
                                </span>
                                <a href="{{ route('post.show', $post) }}"
                                   class="font-bold hover:underline"
                                   style="font-size: 28px; line-height: 1.25; color: #FFFFFF; text-decoration: none;">
                                    {{ $post->judul }}
                                </a>
                                <p style="color: rgba(255,255,255,0.5); font-size: 13px;">
                                    {{ $post->created_at->translatedFormat('d F, Y') }} · Oleh {{ $post->user->name ?? 'Admin' }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach

                @if(!$adaSlide)
                    <div class="featured-news-card" style="background: #161B22;">
                        <div class="absolute inset-0 flex items-center justify-center" style="z-index:20;">
                            <div style="text-align: center;">
                                <div style="font-size: 48px; margin-bottom: 12px; opacity: 0.3;">🖼️</div>
                                <span class="font-bold" style="font-size: 18px; color: #9BA8B5;">
                                    Belum Ada Post — Tambahkan via Dashboard
                                </span>
                            </div>
                        </div>
                    </div>
                @endif

            </div>

            {{-- Dots --}}
            <div class="carousel-dots" id="carouselDots"></div>

            {{-- Nav Buttons --}}
            <div class="carousel-nav">
                <button class="slider-btn" id="btnPrev">
                    <img src="{{ asset('assets/images/icons/arrow.svg') }}" alt="prev" style="width: 13px; height: 13px;" />
                </button>
                <button class="slider-btn" id="btnNext" style="transform: rotate(180deg);">
                    <img src="{{ asset('assets/images/icons/arrow.svg') }}" alt="next" style="width: 13px; height: 13px;" />
                </button>
            </div>

        </div>
    </div>
</section>

<script>
    (function () {
        var track = document.getElementById('carouselTrack');
        var dotsContainer = document.getElementById('carouselDots');
        var slides = track ? track.querySelectorAll('.featured-news-card') : [];
        var total = slides.length;
        var current = 0;
        var autoplayInterval;

        if (total > 1) {
            for (var i = 0; i < total; i++) {
                var dot = document.createElement('div');
                dot.className = 'dot' + (i === 0 ? ' active' : '');
                dot.dataset.index = i;
                dot.addEventListener('click', function () {
                    goTo(parseInt(this.dataset.index));
                    resetAutoplay();
                });
                dotsContainer.appendChild(dot);
            }
        }

        function updateDots() {
            var dots = dotsContainer.querySelectorAll('.dot');
            dots.forEach(function (d, i) {
                d.classList.toggle('active', i === current);
            });
        }

        function goTo(index) {
            if (total === 0) return;
            current = (index + total) % total;
            track.style.transform = 'translateX(-' + (current * 100) + '%)';
            updateDots();
        }

        function startAutoplay() {
            autoplayInterval = setInterval(function () {
                goTo(current + 1);
            }, 4500);
        }

        function resetAutoplay() {
            clearInterval(autoplayInterval);
            startAutoplay();
        }

        var btnPrev = document.getElementById('btnPrev');
        var btnNext = document.getElementById('btnNext');

        if (btnPrev) btnPrev.addEventListener('click', function () { goTo(current - 1); resetAutoplay(); });
        if (btnNext) btnNext.addEventListener('click', function () { goTo(current + 1); resetAutoplay(); });

        var startX = 0;
        if (track) {
            track.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; });
            track.addEventListener('touchend', function (e) {
                var diff = startX - e.changedTouches[0].clientX;
                if (diff > 50) goTo(current + 1);
                else if (diff < -50) goTo(current - 1);
                resetAutoplay();
            });
        }

        startAutoplay();
    })();
</script>
