<!DOCTYPE html>
<html lang="id">
@include('components._head')
<body class="font-[Poppins] bg-[#F9F9FC]">

    @include('components._navbar')

    <main>
        @include('components._galeri')

        <section class="max-w-[1130px] mx-auto" style="margin-top: 72px;">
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
