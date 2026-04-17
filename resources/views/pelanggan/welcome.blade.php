<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'lapango') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen">
        
        {{-- Hero Section with Integrated Navbar --}}
        <div class="relative overflow-hidden">
            <header class="absolute inset-x-0 top-0 z-50">
                <nav class="flex items-center justify-between p-6 lg:px-8" aria-label="Global">
                    <div class="flex lg:flex-1">
                        <a href="{{ route('home') }}" class="-m-1.5 p-1.5">
                            <span class="sr-only">lapango</span>
                            <img class="h-8 w-auto" src="https://tailwindui.com/img/logos/mark.svg?color=indigo&shade=500" alt="">
                        </a>
                    </div>
                    <div class="hidden lg:flex lg:gap-x-12">
                        <a href="{{ route('home') }}" class="text-sm font-semibold leading-6 text-white hover:text-indigo-100 transition-colors">Beranda</a>
                        <a href="{{ route('lapangan.index') }}" class="text-sm font-semibold leading-6 text-white hover:text-indigo-100 transition-colors">Lapangan</a>
                        <a href="#" class="text-sm font-semibold leading-6 text-white hover:text-indigo-100 transition-colors">Tentang Kami</a>
                    </div>
                    <div class="hidden lg:flex lg:flex-1 lg:justify-end items-center gap-x-6">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-sm font-semibold leading-6 text-white hover:text-indigo-100 transition-colors">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-semibold leading-6 text-white hover:text-indigo-100 transition-colors">Masuk</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="rounded-md bg-indigo-500 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-400 transition-colors">Daftar</a>
                            @endif
                        @endauth
                    </div>
                </nav>
            </header>

            <main class="relative isolate min-h-[85vh] sm:min-h-[80vh] flex items-center justify-center py-24 sm:py-32">
                <img src="{{ asset('images/bg.webp') }}" alt="" class="absolute inset-0 -z-10 h-full w-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/60 to-black/30 -z-10"></div>
                
                <div class="mx-auto max-w-5xl text-center px-6 lg:px-8">
                    <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-6xl leading-tight">
                        Temukan & Booking Lapangan Terbaik di Kotamu
                    </h1>
                    <p class="mt-6 text-lg leading-8 text-gray-200 max-w-2xl mx-auto">
                        Akses instan ke ratusan GOR dan lapangan olahraga. Pesan jadwalmu dalam hitungan detik.
                    </p>

                    {{-- Modern Floating Search Bar --}}
                    <div class="mt-12">
                        <form action="{{ route('home') }}" method="GET" class="bg-white p-2.5 md:p-2 rounded-xl md:rounded-full shadow-2xl max-w-3xl mx-auto flex flex-col md:flex-row items-center gap-2 md:gap-0 ring-1 ring-black/5">
                            <div class="relative w-full md:flex-1">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                                    <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" /></svg>
                                </div>
                                <input type="text" name="query" id="hero-query" value="{{ $old_query ?? '' }}" class="w-full bg-transparent border-none focus:ring-0 text-gray-800 placeholder-gray-400 pl-11 pr-4 py-3 text-sm font-medium" placeholder="Cari nama GOR atau lapangan...">
                            </div>
                            <div class="hidden md:block w-px h-6 bg-gray-200"></div>
                            <div class="relative w-full md:w-auto">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                                    <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9.69 18.933l.003.001C9.89 19.02 10 19 10 19s.11.02.308-.066l.002-.001.006-.003.018-.008a5.741 5.741 0 00.281-.14c.186-.106.36-.24.52-.392l.018-.017c.24-.24.45-.516.635-.817l.018-.03a5.745 5.745 0 00.28-1.151l.006-.044a5.742 5.742 0 00.036-.586l.002-.042a5.74 5.74 0 00-.012-1.036.001-.002-3.639-8.608a.75.75 0 00-.55-.542l-3.64-1.51a.75.75 0 00-.89.135l-3.64 3.64a.75.75 0 00.135.89l1.51 3.64a.75.75 0 00.542.55zM4.75 8.25a.75.75 0 011.06 0l1.94 1.94a.75.75 0 11-1.06 1.06L4.75 9.31a.75.75 0 010-1.06z" clip-rule="evenodd" /></svg>
                                </div>
                                <select id="hero-alamat" name="alamat" class="w-full md:w-auto bg-transparent border-none focus:ring-0 text-gray-800 py-3 pl-11 pr-8 text-sm font-medium appearance-none">
                                    <option value="" class="font-medium">Semua Lokasi</option>
                                    @foreach($alamats as $alamat)
                                        <option value="{{ $alamat }}" class="font-medium" {{ ($old_alamat ?? '') == $alamat ? 'selected' : '' }}>{{ $alamat }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="w-full md:w-auto bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-6 rounded-xl md:rounded-full transition-all shadow-md hover:shadow-lg">
                                Cari
                            </button>
                        </form>
                        <p class="mt-4 text-sm text-gray-300">
                            Atau <a href="{{ route('lapangan.index') }}" class="font-semibold underline hover:text-white transition-colors">lihat semua lapangan</a>.
                        </p>
                    </div>
                </div>
            </main>
        </div>

        {{-- Main Content Area --}}
        <div class="bg-gray-50">
            {{-- This logic block for search results is preserved as is --}}
            @if($is_search)
                <section id="hasil-pencarian" class="py-16 sm:py-20">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="text-center max-w-3xl mx-auto">
                            <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Hasil Pencarian</h2>
                            <p class="mt-4 text-lg text-gray-600">Menampilkan lapangan berdasarkan kriteria pencarian Anda.</p>
                            <div class="mt-6">
                                <a href="{{ route('home') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500 transition-colors">
                                    <i class="fas fa-times mr-1"></i>
                                    Hapus Filter & Lihat Semua Lapangan
                                </a>
                            </div>
                        </div>

                        <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-8">
                            @forelse($lapangans as $lapangan)
                                <div class="flex flex-col bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 {{ !$lapangan->has_active_jadwal ? 'opacity-80' : '' }}">
                                    <a href="{{ route('lapangan.show', $lapangan) }}" class="block aspect-video relative">
                                        <img src="{{ $lapangan->image_url }}" alt="{{ $lapangan->name }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300 {{ !$lapangan->has_active_jadwal ? 'grayscale' : '' }}" loading="lazy">
                                        @if(!$lapangan->has_active_jadwal)
                                            <div class="absolute inset-0 bg-black/20 flex items-center justify-center">
                                                <span class="bg-rose-600 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">Belum Ada Jadwal</span>
                                            </div>
                                        @endif
                                    </a>
                                    <div class="p-6 flex-grow flex flex-col">
                                        <div class="flex-grow">
                                            <div class="flex items-center justify-between mb-2">
                                                <span class="inline-block bg-emerald-100 text-emerald-700 text-xs font-semibold px-2 py-1 rounded-full">{{ $lapangan->type }}</span>
                                                @if(!$lapangan->has_active_jadwal)
                                                    <span class="text-rose-600 text-[10px] font-bold uppercase tracking-tighter">Segera Hadir</span>
                                                @endif
                                            </div>
                                            <h3 class="text-xl font-semibold text-slate-900 mb-2">{{ $lapangan->name }}</h3>
                                            <p class="text-slate-800 font-bold text-lg mb-4">
                                                Rp {{ number_format($lapangan->price_per_hour, (int) $lapangan->price_per_hour == $lapangan->price_per_hour ? 0 : 2, ',', '.') }}
                                                <span class="text-sm font-normal text-slate-600">/ jam</span>
                                            </p>
                                            <p class="text-slate-600 text-sm mb-4 line-clamp-2">{{ Str::limit($lapangan->description, 100) }}</p>
                                        </div>
                                        <div class="mt-4 flex gap-x-3">
                                            <a href="{{ route('lapangan.show', $lapangan) }}" class="flex-1 text-center bg-slate-200 text-slate-800 py-2.5 px-4 rounded-lg hover:bg-slate-300 transition font-semibold text-sm">
                                                {{ $lapangan->has_active_jadwal ? 'Lihat Detail' : 'Jadwal Belum Ada' }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full bg-white rounded-lg p-12 text-center border-2 border-dashed border-gray-200">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                                    </svg>
                                    <h3 class="mt-2 text-lg font-medium text-gray-900">Pencarian Tidak Ditemukan</h3>
                                    <p class="mt-1 text-sm text-gray-500">Maaf, kami tidak dapat menemukan lapangan yang sesuai dengan kriteria Anda.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </section>
            @else
                {{-- Section: Lapangan Pilihan (Featured) --}}
                <section id="lapangan-pilihan" class="py-16 sm:py-20">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="text-left sm:text-center max-w-3xl mx-auto">
                            <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Lapangan Pilihan</h2>
                            <p class="mt-4 text-lg text-gray-600">Beberapa lapangan olahraga yang kami rekomendasikan untuk Anda.</p>
                        </div>

                        <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-8">
                            @forelse($featuredLapangans as $lapangan)
                                <div class="flex flex-col bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 {{ !$lapangan->has_active_jadwal ? 'opacity-80' : '' }}">
                                    <a href="{{ route('lapangan.show', $lapangan) }}" class="block aspect-video relative">
                                        <img src="{{ $lapangan->image_url }}" alt="{{ $lapangan->name }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300 {{ !$lapangan->has_active_jadwal ? 'grayscale' : '' }}" loading="lazy">
                                        @if(!$lapangan->has_active_jadwal)
                                            <div class="absolute inset-0 bg-black/20 flex items-center justify-center">
                                                <span class="bg-rose-600 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">Belum Ada Jadwal</span>
                                            </div>
                                        @endif
                                    </a>
                                    <div class="p-6 flex-grow flex flex-col">
                                        <div class="flex-grow">
                                            <div class="flex items-center justify-between mb-2">
                                                <span class="inline-block bg-emerald-100 text-emerald-700 text-xs font-semibold px-2 py-1 rounded-full">{{ $lapangan->type }}</span>
                                                @if(!$lapangan->has_active_jadwal)
                                                    <span class="text-rose-600 text-[10px] font-bold uppercase tracking-tighter">Segera Hadir</span>
                                                @endif
                                            </div>
                                            <h3 class="text-xl font-semibold text-slate-900 mb-2">{{ $lapangan->name }}</h3>
                                            <p class="text-slate-800 font-bold text-lg mb-4">
                                                Rp {{ number_format($lapangan->price_per_hour, (int) $lapangan->price_per_hour == $lapangan->price_per_hour ? 0 : 2, ',', '.') }}
                                                <span class="text-sm font-normal text-slate-600">/ jam</span>
                                            </p>
                                            <p class="text-slate-600 text-sm mb-4 line-clamp-2">{{ Str::limit($lapangan->description, 100) }}</p>
                                        </div>
                                        <div class="mt-4 flex gap-x-3">
                                            <a href="{{ route('lapangan.show', $lapangan) }}" class="flex-1 text-center bg-slate-200 text-slate-800 py-2.5 px-4 rounded-lg hover:bg-slate-300 transition font-semibold text-sm">
                                                {{ $lapangan->has_active_jadwal ? 'Lihat Detail' : 'Jadwal Belum Ada' }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full bg-white rounded-lg p-12 text-center border-2 border-dashed border-gray-200">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456L16.5 14.25l.398 1.197a3.375 3.375 0 002.456 2.456L20.25 18l-1.197.398a3.375 3.375 0 00-2.456 2.456z" />
                                    </svg>
                                    <h3 class="mt-2 text-lg font-medium text-gray-900">Belum Ada Lapangan Pilihan</h3>
                                    <p class="mt-1 text-sm text-gray-500">Lapangan yang baru terdaftar di platform kami akan muncul di sini.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </section>

                {{-- Section: Lapangan Terbaru (Latest) --}}
                <section class="py-16 sm:py-20">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="text-left sm:text-center max-w-3xl mx-auto">
                            <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Baru Bergabung</h2>
                            <p class="mt-4 text-lg text-gray-600">Jelajahi lapangan-lapangan yang baru terdaftar di platform kami.</p>
                        </div>
                        
                        <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-8">
                            @forelse($latestLapangans as $lapangan)
                                <div class="flex flex-col bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 {{ !$lapangan->has_active_jadwal ? 'opacity-80' : '' }}">
                                    <a href="{{ route('lapangan.show', $lapangan) }}" class="block aspect-video relative">
                                        <img src="{{ $lapangan->image_url }}" alt="{{ $lapangan->name }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300 {{ !$lapangan->has_active_jadwal ? 'grayscale' : '' }}" loading="lazy">
                                        @if(!$lapangan->has_active_jadwal)
                                            <div class="absolute inset-0 bg-black/20 flex items-center justify-center">
                                                <span class="bg-rose-600 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">Belum Ada Jadwal</span>
                                            </div>
                                        @endif
                                    </a>
                                    <div class="p-6 flex-grow flex flex-col">
                                        <div class="flex-grow">
                                            <div class="flex items-center justify-between mb-2">
                                                <span class="inline-block bg-emerald-100 text-emerald-700 text-xs font-semibold px-2 py-1 rounded-full">{{ $lapangan->type }}</span>
                                                @if(!$lapangan->has_active_jadwal)
                                                    <span class="text-rose-600 text-[10px] font-bold uppercase tracking-tighter">Segera Hadir</span>
                                                @endif
                                            </div>
                                            <h3 class="text-xl font-semibold text-slate-900 mb-2">{{ $lapangan->name }}</h3>
                                            <p class="text-slate-800 font-bold text-lg mb-4">
                                                Rp {{ number_format($lapangan->price_per_hour, (int) $lapangan->price_per_hour == $lapangan->price_per_hour ? 0 : 2, ',', '.') }}
                                                <span class="text-sm font-normal text-slate-600">/ jam</span>
                                            </p>
                                            <p class="text-slate-600 text-sm mb-4 line-clamp-2">{{ Str::limit($lapangan->description, 100) }}</p>
                                        </div>
                                        <div class="mt-4 flex gap-x-3">
                                            <a href="{{ route('lapangan.show', $lapangan) }}" class="flex-1 text-center bg-slate-200 text-slate-800 py-2.5 px-4 rounded-lg hover:bg-slate-300 transition font-semibold text-sm">
                                                {{ $lapangan->has_active_jadwal ? 'Lihat Detail' : 'Jadwal Belum Ada' }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full bg-white rounded-lg p-12 text-center border-2 border-dashed border-gray-200">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456L16.5 14.25l.398 1.197a3.375 3.375 0 002.456 2.456L20.25 18l-1.197.398a3.375 3.375 0 00-2.456 2.456z" />
                                    </svg>
                                    <h3 class="mt-2 text-lg font-medium text-gray-900">Belum Ada Lapangan Terbaru</h3>
                                    <p class="mt-1 text-sm text-gray-500">Lapangan yang baru terdaftar di platform kami akan muncul di sini.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </section>
            @endif
        </div>
    </div>
</body>
</html>
