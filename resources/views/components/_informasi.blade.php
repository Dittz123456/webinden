<!-- INFORMASI TERKINI (DINAMIS DARI POSTS) -->
<div id="Informasi-Terkini" class="flex flex-col" style="gap: 24px; width: 66.6%;">

    {{-- Header --}}
    <div class="flex justify-between items-end">
        <div>
            <span style="font-size: 10px; font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase; color: #E8632A; display: block; margin-bottom: 6px;">Informasi Terkini</span>
            <h2 style="font-size: 22px; font-weight: 700; color: #F0E6FF; letter-spacing: -0.01em;">Berita Terbaru</h2>
        </div>
        <a href="{{ route('post.index') }}"
           style="font-size: 13px; font-weight: 600; color: #E8632A; text-decoration: none; display: flex; align-items: center; gap: 4px;">
            Lihat Semua →
        </a>
    </div>

    {{-- Cards --}}
    <div class="flex" style="gap: 16px;">
        @forelse($posts->take(2) as $post)
            @php
                $thumbnail = $post->gambar;
                if (!$thumbnail) {
                    $galery = App\Models\Galery::where('kategori_id', $post->kategori_id)
                                ->whereHas('fotos')
                                ->with('fotos')
                                ->first();
                    if ($galery && $galery->fotos->isNotEmpty()) {
                        $thumbnail = $galery->fotos->first()->gambar;
                    }
                }
            @endphp

            <a href="{{ route('post.show', $post) }}"
               style="width: 50%; text-decoration: none; display: block; background: #1A1028; border: 1px solid rgba(232,99,42,0.15); border-radius: 16px; overflow: hidden; transition: all 0.25s;"
               onmouseover="this.style.borderColor='rgba(232,99,42,0.4)'; this.style.transform='translateY(-3px)'; this.style.boxShadow='0 12px 32px rgba(232,99,42,0.1)';"
               onmouseout="this.style.borderColor='rgba(232,99,42,0.15)'; this.style.transform='translateY(0)'; this.style.boxShadow='none';">

                {{-- Thumbnail --}}
                <div style="width: 100%; height: 160px; position: relative; overflow: hidden;">
                    <span style="position: absolute; top: 12px; left: 12px; z-index: 10; font-size: 9px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; background: #E8632A; color: white; padding: 3px 10px; border-radius: 999px;">
                        {{ strtoupper($post->kategori->nama ?? 'BERITA') }}
                    </span>

                    @if($thumbnail)
                        <img src="{{ asset('storage/' . $thumbnail) }}"
                             style="width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.4s ease;"
                             onmouseover="this.style.transform='scale(1.05)';"
                             onmouseout="this.style.transform='scale(1)';"
                             alt="{{ $post->judul }}" />
                    @else
                        <img src="{{ asset('assets/images/thumbnails/th-building.png') }}"
                             style="width: 100%; height: 100%; object-fit: cover; display: block;"
                             alt="{{ $post->judul }}" />
                    @endif

                    <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(26,16,40,0.7) 0%, transparent 60%); pointer-events: none;"></div>
                </div>

                {{-- Body --}}
                <div style="padding: 16px 18px; display: flex; flex-direction: column; gap: 6px;">
                    <h3 style="font-size: 14px; font-weight: 600; line-height: 1.5; color: #F0E6FF;">{{ $post->judul }}</h3>
                    <p style="font-size: 12px; color: #7A6B8A;">{{ $post->created_at->translatedFormat('d M, Y') }}</p>
                </div>

            </a>
        @empty
            <div style="display: flex; align-items: center; justify-content: center; width: 100%; padding: 60px 0; background: #1A1028; border-radius: 16px; border: 1px solid rgba(232,99,42,0.1);">
                <div style="text-align: center;">
                    <div style="font-size: 36px; margin-bottom: 10px; opacity: 0.3;">📰</div>
                    <span style="font-size: 14px; color: #7A6B8A; font-weight: 500;">Belum ada informasi — Tambahkan post via Dashboard</span>
                </div>
            </div>
        @endforelse
    </div>

</div>
