<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
    @endif
</head>

<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex p-6 lg:p-8 items-center  min-h-screen flex-col">
    <header class="w-full lg:max-w-5xl max-w-[335px] text-sm mb-6 pb-6 not-has-[nav]:hidden border-b border-zinc-800">
        @if (Route::has('login'))
            <nav class="flex items-center justify-between gap-4">
                <h1 class="inline-block bg-gradient-to-r from-blue-700 to-sky-500 bg-clip-text text-transparent text-3xl font-semibold">Manajemen Inventaris</h1>

                @auth
                    <a href="{{ url('/dashboard') }}"
                        class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                        Dashboard
                    </a>
                @else
                    <div class="flex items-center gap-4">
                        <a href="{{ route('login') }}"
                        class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] text-[#1b1b18] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal">
                        Log in
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                            Register
                        </a>
                    </div>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    <!-- merchandise content -->
    <div class="space-y-5 max-w-5xl">
        <div data-aos="fade-up" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4 gap-5">

            @foreach ($product as $p)
                <div
                    class="bg-gradient-to-tr from-black to-zinc-900 w-full aspect-square p-2 border border-zinc-800 rounded-2xl overflow-hidden hover:brightness-105 transition">

                    <a href="{{ route('form.create') }}"
                        class="group relative flex h-full w-full overflow-hidden rounded-xl focus:outline-none focus-visible:ring-4 focus-visible:ring-white/30">

                        <!-- Gambar -->
                        <img src="{{ asset('storage/' . $p->gambar_produk) }}" alt="{{ $p->nama_produk }} image"
                            class="h-full w-full object-cover object-center bg-zinc-800 transition-transform duration-500 group-hover:scale-105" />

                        <!-- Overlay -->
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/50 to-transparent text-white transition-opacity duration-300">
                            <div class="absolute inset-x-0 bottom-0 space-y-4 p-4">
                                <h3 class="text-2xl font-semibold">{{ $p->nama_produk }}</h3>

                                <div class="flex flex-col">
                                    <p class="text-base font-semibold">{{ $p->kategori }}</p>
                                    <p class="text-base font-semibold">Tersedia {{ $p->stok_barang }}</p>
                                </div>

                                <x-primary-button>Isi form untuk meminjam</x-primary-button>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach

        </div>

        @if (Route::has('login'))
            <div class="h-14.5 hidden lg:block"></div>
        @endif
</body>

</html>