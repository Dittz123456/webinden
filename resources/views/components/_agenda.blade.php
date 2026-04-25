<!-- AGENDA SEKOLAH (DINAMIS DARI POSTS) -->
<div id="Agenda-Sekolah" class="flex flex-col" style="gap: 24px; width: 33.4%;">

    {{-- Header --}}
    <div class="flex justify-between items-end">
        <div>
            <span style="font-size: 10px; font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase; color: #E8632A; display: block; margin-bottom: 6px;">Agenda Sekolah</span>
            <h2 style="font-size: 22px; font-weight: 700; color: #F0E6FF; letter-spacing: -0.01em;">Jadwal Mendatang</h2>
        </div>
        <a href="{{ route('post.index') }}"
           style="font-size: 13px; font-weight: 600; color: #E8632A; text-decoration: none;">
            Lihat Semua →
        </a>
    </div>

    {{-- Cards --}}
    <div class="flex flex-col" style="gap: 10px;">
        @forelse($posts->skip(2)->take(3) as $post)
            <a href="{{ route('post.show', $post) }}"
               style="text-decoration: none; display: block; background: #1A1028; border: 1px solid rgba(232,99,42,0.15); border-radius: 14px; padding: 16px; transition: all 0.2s;"
               onmouseover="this.style.borderColor='rgba(232,99,42,0.4)'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 24px rgba(232,99,42,0.1)';"
               onmouseout="this.style.borderColor='rgba(232,99,42,0.15)'; this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                <div style="display: flex; align-items: center; gap: 14px;">

                    {{-- Tanggal --}}
                    <div style="min-width: 44px; text-align: center; background: rgba(232,99,42,0.1); border: 1px solid rgba(232,99,42,0.2); border-radius: 10px; padding: 8px 6px;">
                        <span style="display: block; font-size: 20px; font-weight: 800; color: #E8632A; line-height: 1;">{{ $post->created_at->format('d') }}</span>
                        <span style="display: block; font-size: 9px; font-weight: 700; color: #7A6B8A; letter-spacing: 0.1em; text-transform: uppercase; margin-top: 2px;">{{ strtoupper($post->created_at->translatedFormat('M')) }}</span>
                    </div>

                    {{-- Divider --}}
                    <div style="width: 1px; height: 36px; background: rgba(255,255,255,0.06); flex-shrink: 0;"></div>

                    {{-- Info --}}
                    <div style="flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 4px;">
                        <h3 style="font-size: 13px; font-weight: 600; line-height: 1.45; color: #F0E6FF; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">{{ $post->judul }}</h3>
                        <p style="font-size: 11px; color: #7A6B8A;">{{ $post->kategori->judul ?? $post->kategori->nama ?? 'Umum' }}</p>
                    </div>

                </div>
            </a>
        @empty
            <div style="display: flex; align-items: center; justify-content: center; padding: 40px 0; background: #1A1028; border-radius: 16px; border: 1px solid rgba(232,99,42,0.1);">
                <div style="text-align: center;">
                    <div style="font-size: 32px; margin-bottom: 8px; opacity: 0.3;">📅</div>
                    <span style="font-size: 13px; color: #7A6B8A; font-weight: 500;">Belum ada agenda</span>
                </div>
            </div>
        @endforelse
    </div>

</div>
