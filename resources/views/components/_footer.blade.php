<!-- FOOTER -->
<footer style="background: #080C12; color: white; margin-top: 80px;">
    <div class="max-w-7xl mx-auto" style="padding: 0 24px;">

        {{-- Atas: 3 kolom --}}
        <div style="display: grid; grid-template-columns: 1.5fr 1fr 1fr; gap: 48px; padding: 56px 0 48px;">

            {{-- Kolom 1: Logo & Deskripsi --}}
            <div>
                <div class="flex items-center" style="gap: 10px; margin-bottom: 16px;">
                    <div style="width: 36px; height: 36px; border-radius: 50%; overflow: hidden; border: 2px solid rgba(232,99,42,0.6); display: flex; flex-direction: column; flex-shrink: 0;">
                        <div style="flex: 1; background: #E8632A;"></div>
                        <div style="flex: 1; background: #EAE6DF;"></div>
                    </div>
                    <span class="font-bold" style="font-size: 16px; color: #EAE6DF;">WEB Galeri Sejarah</span>
                </div>
                <p style="font-size: 13px; color: rgba(255,255,255,0.45); line-height: 1.8; margin: 0;">
                    Website dokumentasi kegiatan sejarah kemerdekaan Indonesia. Dibuat untuk Uji Kompetensi Keahlian PPLG.
                </p>
            </div>

            {{-- Kolom 2: Navigasi --}}
            <div>
                <p style="font-size: 11px; font-weight: 700; color: #E8632A; text-transform: uppercase; letter-spacing: 2px; margin: 0 0 16px 0;">Navigasi</p>
                <a href="{{ route('beranda') }}#Galeri-Sekolah" style="display: block; font-size: 13px; color: rgba(255,255,255,0.55); text-decoration: none; padding: 5px 0;">Galeri</a>
                <a href="{{ route('beranda') }}#Informasi-Terkini" style="display: block; font-size: 13px; color: rgba(255,255,255,0.55); text-decoration: none; padding: 5px 0;">Informasi</a>
                <a href="{{ route('beranda') }}#Agenda-Sekolah" style="display: block; font-size: 13px; color: rgba(255,255,255,0.55); text-decoration: none; padding: 5px 0;">Agenda</a>
                <a href="{{ route('beranda') }}#Peta-Sekolah" style="display: block; font-size: 13px; color: rgba(255,255,255,0.55); text-decoration: none; padding: 5px 0;">Peta</a>
            </div>

            {{-- Kolom 3: Tentang --}}
            <div>
                <p style="font-size: 11px; font-weight: 700; color: #E8632A; text-transform: uppercase; letter-spacing: 2px; margin: 0 0 16px 0;">Tentang</p>
                <span style="display: block; font-size: 13px; color: rgba(255,255,255,0.55); padding: 5px 0;">SMK Al HAFIDZ</span>
                <span style="display: block; font-size: 13px; color: rgba(255,255,255,0.55); padding: 5px 0;">Program PPLG</span>
                <span style="display: block; font-size: 13px; color: rgba(255,255,255,0.55); padding: 5px 0;">Uji Kompetensi Keahlian</span>
            </div>

        </div>

        {{-- Bawah: Copyright --}}
        <div style="border-top: 1px solid rgba(255,255,255,0.06); padding: 20px 0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
            <p style="font-size: 12px; color: rgba(255,255,255,0.3); margin: 0;">&copy; {{ date('Y') }} · Uji Kompetensi Keahlian PPLG</p>
            <div style="display: flex; align-items: center; gap: 6px;">
                <span style="width: 10px; height: 10px; border-radius: 50%; background: #E8632A; display: inline-block;"></span>
                <span style="width: 10px; height: 10px; border-radius: 50%; background: rgba(255,255,255,0.4); display: inline-block;"></span>
                <span style="font-size: 12px; color: rgba(255,255,255,0.3);">Dibuat dengan semangat kemerdekaan</span>
            </div>
        </div>

    </div>
</footer>
