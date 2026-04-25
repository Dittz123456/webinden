<nav id="Navbar" style="background: rgba(22,27,34,0.95); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.07); padding: 0 24px; position: sticky; top: 12px; z-index: 50; border-radius: 999px; max-width: 1200px; margin: 12px auto 0; left: 0; right: 0;">
    <div class="max-w-7xl mx-auto flex justify-between items-center" style="height: 64px; flex-wrap: nowrap;">

        {{-- Logo --}}
        <a href="{{ route('beranda') }}" class="flex items-center" style="gap: 8px; text-decoration: none; flex-shrink: 0;">
            <div style="width: 38px; height: 38px; border-radius: 50%; overflow: hidden; border: 2px solid #B91C1C; display: flex; flex-direction: column; flex-shrink: 0;">
                <div style="flex: 1; background: #B91C1C;"></div>
                <div style="flex: 1; background: #EAE6DF;"></div>
            </div>
            <div>
                <div class="font-bold" style="font-size: 15px; color: #EAE6DF; letter-spacing: 0.3px; white-space: nowrap;">WEB Galeri Sejarah Indonesia</div>
                <div style="font-size: 9px; color: #E8632A; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;">Dokumentasi Kemerdekaan</div>
            </div>
        </a>

        {{-- Kanan: Menu + Hamburger --}}
        <div style="display: flex; align-items: center; gap: 2px; flex-wrap: nowrap; flex-shrink: 0;">
            <a href="{{ route('beranda') }}#Galeri-Sekolah" style="font-size: 13px; padding: 6px 10px; border-radius: 999px; color: #9BA8B5; text-decoration: none; white-space: nowrap;">Galeri</a>
            <a href="{{ route('beranda') }}#Informasi-Terkini" style="font-size: 13px; padding: 6px 10px; border-radius: 999px; color: #9BA8B5; text-decoration: none; white-space: nowrap;">Informasi</a>
            <a href="{{ route('beranda') }}#Agenda-Sekolah" style="font-size: 13px; padding: 6px 10px; border-radius: 999px; color: #9BA8B5; text-decoration: none; white-space: nowrap;">Agenda</a>
            <a href="{{ route('beranda') }}#Peta-Sekolah" style="font-size: 13px; padding: 6px 10px; border-radius: 999px; color: #9BA8B5; text-decoration: none; white-space: nowrap;">Peta</a>
            <div style="width: 1px; height: 20px; background: rgba(255,255,255,0.07); margin: 0 8px; flex-shrink: 0;"></div>
            <button id="hamburger-btn" onclick="toggleMobileMenu()"
                style="background: none; border: none; cursor: pointer; display: flex; flex-direction: column; gap: 5px; padding: 8px; flex-shrink: 0; border-radius: 8px;">
                <span id="bar1" style="display: block; width: 22px; height: 2px; background: #9BA8B5; border-radius: 2px; transition: all 0.3s;"></span>
                <span id="bar2" style="display: block; width: 22px; height: 2px; background: #9BA8B5; border-radius: 2px; transition: all 0.3s;"></span>
                <span id="bar3" style="display: block; width: 22px; height: 2px; background: #9BA8B5; border-radius: 2px; transition: all 0.3s;"></span>
            </button>
        </div>
    </div>
</nav>

{{-- Mobile Menu --}}
<div id="mobile-menu"
    style="display: none; background: #161B22; border-radius: 24px; margin: 8px auto; max-width: 1200px; padding: 16px; position: sticky; top: 90px; z-index: 49; box-shadow: 0 4px 20px rgba(0,0,0,0.4); border: 1px solid rgba(255,255,255,0.07);">

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 12px;">

        <a href="{{ route('beranda') }}#Galeri-Sekolah"
            style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; padding: 16px; border-radius: 14px; background: rgba(232,99,42,0.1); text-decoration: none; border: 1px solid rgba(232,99,42,0.2);">
            <div style="width: 40px; height: 40px; border-radius: 10px; background: #E8632A; display: flex; align-items: center; justify-content: center;">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
            </div>
            <span style="font-size: 13px; font-weight: 600; color: #E8632A;">Galeri</span>
        </a>

        <a href="{{ route('beranda') }}#Informasi-Terkini"
            style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; padding: 16px; border-radius: 14px; background: rgba(232,99,42,0.1); text-decoration: none; border: 1px solid rgba(232,99,42,0.2);">
            <div style="width: 40px; height: 40px; border-radius: 10px; background: #E8632A; display: flex; align-items: center; justify-content: center;">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2"><path d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l6 6v8a2 2 0 01-2 2z"/><path d="M13 2v6h6M8 13h8M8 17h5"/></svg>
            </div>
            <span style="font-size: 13px; font-weight: 600; color: #E8632A;">Informasi</span>
        </a>

        <a href="{{ route('beranda') }}#Agenda-Sekolah"
            style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; padding: 16px; border-radius: 14px; background: rgba(232,99,42,0.1); text-decoration: none; border: 1px solid rgba(232,99,42,0.2);">
            <div style="width: 40px; height: 40px; border-radius: 10px; background: #E8632A; display: flex; align-items: center; justify-content: center;">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
            </div>
            <span style="font-size: 13px; font-weight: 600; color: #E8632A;">Agenda</span>
        </a>

        <a href="{{ route('beranda') }}#Peta-Sekolah"
            style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; padding: 16px; border-radius: 14px; background: rgba(232,99,42,0.1); text-decoration: none; border: 1px solid rgba(232,99,42,0.2);">
            <div style="width: 40px; height: 40px; border-radius: 10px; background: #E8632A; display: flex; align-items: center; justify-content: center;">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
            <span style="font-size: 13px; font-weight: 600; color: #E8632A;">Peta</span>
        </a>

    </div>

    @auth
        <a href="{{ url('/admin') }}" style="display: flex; align-items: center; justify-content: center; gap: 8px; background: #E8632A; color: white; font-weight: 600; padding: 13px; border-radius: 12px; text-align: center; text-decoration: none; font-size: 14px;">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
            Dashboard
        </a>
    @else
        <a href="{{ url('/admin') }}" style="display: flex; align-items: center; justify-content: center; gap: 8px; background: #E8632A; color: white; font-weight: 600; padding: 13px; border-radius: 12px; text-align: center; text-decoration: none; font-size: 14px;">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2"><path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>
            Login
        </a>
    @endauth

</div>

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        const bar1 = document.getElementById('bar1');
        const bar2 = document.getElementById('bar2');
        const bar3 = document.getElementById('bar3');
        const isOpen = menu.style.display === 'block';

        if (isOpen) {
            menu.style.display = 'none';
            bar1.style.transform = 'none';
            bar2.style.opacity = '1';
            bar3.style.transform = 'none';
        } else {
            menu.style.display = 'block';
            bar1.style.transform = 'translateY(7px) rotate(45deg)';
            bar2.style.opacity = '0';
            bar3.style.transform = 'translateY(-7px) rotate(-45deg)';
        }
    }
</script>
