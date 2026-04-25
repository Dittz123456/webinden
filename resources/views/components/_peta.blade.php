<!-- PETA SEKOLAH -->
<section id="Peta-Sekolah" style="margin-top: 72px;">
    <div style="max-width: 1280px; margin: 0 auto; padding: 0 24px;">

        {{-- Header --}}
        <div class="text-center" style="margin-bottom: 28px;">
            <span style="font-size: 10px; font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase; color: #E8632A; display: block; margin-bottom: 10px;">Peta Sekolah</span>
            <h2 style="font-size: 28px; font-weight: 700; color: #EAE6DF; line-height: 1.2; letter-spacing: -0.01em;">Daerah & Lokasi Ruangan<br>SMK Al HAFIDZ</h2>
        </div>

        {{-- Card --}}
        <div style="background: #161B22; overflow: hidden; display: flex; border-radius: 20px; border: 1px solid rgba(255,255,255,0.07); box-shadow: 0 8px 32px rgba(0,0,0,0.3);">

            {{-- Kiri: Teks & Tombol --}}
            <div class="flex flex-col justify-center" style="width: 40%; padding: 48px 40px; gap: 16px; border-right: 1px solid rgba(255,255,255,0.07);">

                {{-- Icon --}}
                <div style="width: 44px; height: 44px; background: rgba(232,99,42,0.12); border: 1px solid rgba(232,99,42,0.25); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 4px;">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#E8632A" stroke-width="2">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                </div>

                <h3 class="font-bold" style="font-size: 20px; color: #EAE6DF;">Fasilitas Lengkap</h3>
                <p style="font-size: 13px; color: #9BA8B5; line-height: 1.7;">
                    Jelajahi denah sekolah kami untuk menemukan ruang kelas, laboratorium komputer, perpustakaan, hingga fasilitas olahraga dengan mudah.
                </p>

                {{-- Info chips --}}
                <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-top: 4px;">
                    <span style="font-size: 11px; color: #9BA8B5; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.07); padding: 4px 10px; border-radius: 999px;">📚 Perpustakaan</span>
                    <span style="font-size: 11px; color: #9BA8B5; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.07); padding: 4px 10px; border-radius: 999px;">💻 Lab Komputer</span>
                    <span style="font-size: 11px; color: #9BA8B5; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.07); padding: 4px 10px; border-radius: 999px;">⚽ Lapangan</span>
                </div>

                @isset($petaSekolah)
                    @if($petaSekolah->fotos->isNotEmpty())
                        <a href="{{ asset('storage/' . $petaSekolah->fotos->first()->file) }}"
                           target="_blank"
                           style="margin-top: 8px; display: inline-flex; align-items: center; gap: 8px; background: #E8632A; color: white; font-size: 13px; font-weight: 600; padding: 11px 20px; border-radius: 10px; text-decoration: none; width: fit-content; transition: background 0.2s;">
                            Lihat Peta HD ↗
                        </a>
                    @else
                        <a href="https://maps.app.goo.gl/your-link"
                           target="_blank"
                           style="margin-top: 8px; display: inline-flex; align-items: center; gap: 8px; background: #E8632A; color: white; font-size: 13px; font-weight: 600; padding: 11px 20px; border-radius: 10px; text-decoration: none; width: fit-content;">
                            Buka di Google Maps ↗
                        </a>
                    @endif
                @else
                    <a href="https://www.google.com/maps/place/SMK+Al+Hafidz+Leuwiliang/@-6.6368168,106.6316183,17z"
                       target="_blank"
                       style="margin-top: 8px; display: inline-flex; align-items: center; gap: 8px; background: #E8632A; color: white; font-size: 13px; font-weight: 600; padding: 11px 20px; border-radius: 10px; text-decoration: none; width: fit-content;">
                        Buka di Google Maps ↗
                    </a>
                @endisset

            </div>

            {{-- Kanan: Peta --}}
            <div style="width: 60%; height: 380px; position: relative; overflow: hidden;">

                {{-- Overlay tipis di atas peta --}}
                <div style="position: absolute; inset: 0; z-index: 1; pointer-events: none; border-radius: 0 20px 20px 0; box-shadow: inset 0 0 40px rgba(0,0,0,0.3);"></div>

                @isset($petaSekolah)
                    @if($petaSekolah->fotos->isNotEmpty())
                        <a href="{{ asset('storage/' . $petaSekolah->fotos->first()->file) }}" target="_blank">
                            <img src="{{ asset('storage/' . $petaSekolah->fotos->first()->file) }}"
                                 class="w-full h-full object-cover"
                                 alt="Peta Sekolah"
                                 style="cursor: pointer;" />
                        </a>
                    @else
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.081370484461!2d106.63161827403124!3d-6.636816764877144!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69d7529a258b63%3A0x25d4e941025584e4!2sSMK%20Al%20Hafidz%20Leuwiliang!5e0!3m2!1sid!2sid!4v1775792140316!5m2!1sid!2sid"
                            width="100%" height="100%"
                            style="border: 0; display: block; filter: invert(90%) hue-rotate(180deg);"
                            allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    @endif
                @else
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.081370484461!2d106.63161827403124!3d-6.636816764877144!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69d7529a258b63%3A0x25d4e941025584e4!2sSMK%20Al%20Hafidz%20Leuwiliang!5e0!3m2!1sid!2sid!4v1775792140316!5m2!1sid!2sid"
                        width="100%" height="100%"
                        style="border: 0; display: block; filter: invert(90%) hue-rotate(180deg);"
                        allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                @endisset

            </div>

        </div>
    </div>
</section>
