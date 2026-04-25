<!DOCTYPE html>
<html lang="id">
@include('components._head')
<body class="font-[Poppins]" style="background: #0F0A1A;">

    @include('components._navbar')

    <main style="background: #0F0A1A;">
        @include('components._galeri')

        <section style="background: #0F0A1A; max-width: 1280px; margin: 72px auto 0; padding: 0 24px;">
            <div class="flex" style="gap: 30px;">
                @include('components._informasi')
                @include('components._agenda')
            </div>
        </section>

        @include('components._peta')
    </main>

    @include('components._footer')
    @include('components._scripts')

</body>
</html>
