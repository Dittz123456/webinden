<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SMK Indonesia Digital')</title>
    @include('components._head')
</head>
<body class="font-[Poppins] bg-[#0D1117]">

    {{-- Navbar --}}
    @include('components._navbar')

    {{-- Konten Utama --}}
    <main>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

    {{-- Footer --}}
    @include('components._footer')

    {{-- Scripts --}}
    @include('components._scripts')

    @stack('scripts')

</body>
</html>
