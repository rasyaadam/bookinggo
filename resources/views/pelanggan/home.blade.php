<x-app-layout>


    {{-- Bagian: Hero --}}
    <section class="relative h-[60vh] sm:h-[70vh] bg-cover bg-center bg-no-repeat text-white flex items-center justify-center" style="background-image: url('{{ asset('images/bg.webp') }}');">
        {{-- Gelap Overlay --}}
        <div class="absolute inset-0 bg-black/70"></div>
        
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <div class="max-w-3xl mx-auto">
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold tracking-tight !leading-tight">
                    Booking Lapangan, Lebih Cepat & Mudah
                </h1>
                <p class="mt-4 text-lg md:text-xl text-gray-200 max-w-2xl mx-auto">
                    Temukan dan pesan lapangan olahraga favorit Anda di mana saja, kapan saja.
                </p>
                {{-- Form Pencarian Interaktif --}}
                <div class="mt-10 max-w-6xl mx-auto">
                    <form action="{{ route('home') }}" method="GET" class="bg-white/20 backdrop-blur-md p-2 sm:p-3 rounded-2xl shadow-2xl border border-white/30">
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                            {{-- Input Nama --}}
                            <div class="relative md:col-span-4">
                                <label for="hero-query" class="sr-only">Cari</label>
                                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-white/70"></i>
                                <input type="text" name="query" id="hero-query" value="{{ $old_query ?? '' }}" 
                                       class="w-full bg-white/10 text-white pl-11 pr-4 py-3.5 rounded-xl border border-white/20 focus:ring-2 focus:ring-white focus:bg-white/20 placeholder-white/60 transition-all text-sm" 
                                       placeholder="Nama lapangan...">
                            </div>

                            {{-- Dropdown Lokasi --}}
                            <div class="relative md:col-span-3">
                                <label for="hero-alamat" class="sr-only">Lokasi</label>
                                <i class="fas fa-map-marker-alt absolute left-4 top-1/2 -translate-y-1/2 text-white/70"></i>
                                <select id="hero-alamat" name="alamat" 
                                        class="w-full bg-white/10 text-white pl-11 pr-8 py-3.5 rounded-xl border border-white/20 focus:ring-2 focus:ring-white focus:bg-white/20 appearance-none transition-all text-sm">
                                    <option value="" class="text-slate-900">Semua Lokasi</option>
                                    @foreach($alamats as $city)
                                        <option value="{{ $city }}" class="text-slate-900" {{ ($old_alamat ?? '') == $city ? 'selected' : '' }}>{{ $city }}</option>
                                    @endforeach
                                </select>
                                <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-white/50 pointer-events-none text-xs"></i>
                            </div>

                            {{-- Dropdown Tipe (Kategori) --}}
                            <div class="relative md:col-span-3">
                                <label for="hero-type" class="sr-only">Jenis Olahraga</label>
                                <i class="fas fa-volleyball-ball absolute left-4 top-1/2 -translate-y-1/2 text-white/70"></i>
                                <select id="hero-type" name="type" 
                                        class="w-full bg-white/10 text-white pl-11 pr-8 py-3.5 rounded-xl border border-white/20 focus:ring-2 focus:ring-white focus:bg-white/20 appearance-none transition-all text-sm font-medium tracking-tight">
                                    <option value="" class="text-slate-900 italic">Jenis Olahraga</option>
                                    @foreach($sportTypes as $sport)
                                        <option value="{{ $sport }}" class="text-slate-900" {{ ($old_type ?? '') == $sport ? 'selected' : '' }}>{{ strtoupper($sport) }}</option>
                                    @endforeach
                                </select>
                                <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-white/50 pointer-events-none text-xs"></i>
                            </div>

                            {{-- Tombol Cari --}}
                            <div class="md:col-span-2">
                                <button type="submit" class="w-full h-full bg-white text-indigo-700 hover:bg-indigo-50 px-4 py-3.5 rounded-xl text-sm font-bold transition-all shadow-lg flex items-center justify-center gap-2">
                                    <i class="fas fa-search"></i>
                                    TEMUKAN
                                </button>
                            </div>
                        </div>
                    </form>
                    <p class="mt-4 text-xs text-white/70 font-medium tracking-wide text-center">
                        Bebas pilih filter apa saja atau <a href="{{ route('lapangan.index') }}" class="text-white underline decoration-white/30 hover:decoration-white transition-all">jelajahi semua lapangan</a>
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- Area Konten Utama --}}
    <div class="bg-gray-50">

        {{-- Blok logika ini untuk hasil pencarian dipertahankan seperti semula --}}
        @if($is_search)
            <section id="hasil-pencarian" class="py-16 sm:py-24">
                <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-3xl mx-auto mb-12">
                        <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Hasil Pencarian</h2>
                        <p class="mt-4 text-lg text-gray-600">Menampilkan lapangan berdasarkan kriteria pencarian Anda.</p>
                        <div class="mt-6">
                            <a href="{{ route('home') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500 transition-colors">
                                <i class="fas fa-times mr-1"></i>
                                Hapus Filter & Lihat Semua Lapangan
                            </a>
                        </div>
                    </div>

                    <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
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
                                <div class="p-6 flex-grow flex flex-col relative"> 
                                    <div class="flex-grow">
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="inline-block bg-emerald-100 text-emerald-700 text-xs font-semibold px-2 py-1 rounded-full">{{ $lapangan->type }}</span>
                                            @if(!$lapangan->has_active_jadwal)
                                                <span class="text-rose-600 text-[10px] font-bold uppercase tracking-tighter">Segera Hadir</span>
                                            @endif
                                        </div>
                                        <h3 class="text-xl font-semibold text-slate-900 mb-1 leading-tight">{{ $lapangan->name }}</h3>
                                        <div class="flex items-center text-slate-500 text-[11px] font-bold uppercase tracking-wider mb-3">
                                            <i class="fas fa-map-marker-alt mr-1.5 text-rose-500"></i>
                                            {{ $lapangan->short_alamat }}
                                        </div>
                                        {{-- Bagian untuk menampilkan rating bintang --}}
                                        <div class="flex items-center mb-3"> {{-- Tambahkan margin bawah agar terpisah dari harga --}}
                                            @if ($lapangan->average_rating > 0)
                                                @php
                                                    $rating = $lapangan->average_rating;
                                                    $max_stars = 5;
                                                    $full_stars = floor($rating);
                                                    $decimal_part = $rating - $full_stars;
                                                    $has_half_star = ($decimal_part >= 0.3 && $decimal_part < 0.7); // Menentukan apakah menampilkan setengah bintang
                                                    $empty_stars = $max_stars - $full_stars - ($has_half_star ? 1 : 0);
                                                @endphp

                                                {{-- Menampilkan bintang penuh --}}
                                                @for ($i = 0; $i < $full_stars; $i++)
                                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                                @endfor
                                                {{-- Menampilkan setengah bintang jika ada --}}
                                                @if ($has_half_star)
                                                    <i class="fas fa-star-half-alt text-yellow-400 text-sm"></i>
                                                @endif
                                                {{-- Menampilkan bintang kosong --}}
                                                @for ($i = 0; $i < $empty_stars; $i++)
                                                    <i class="far fa-star text-yellow-400 text-sm"></i>
                                                @endfor
                                                {{-- Menampilkan angka ratingnya --}}
                                                <span class="text-yellow-500 font-semibold ml-1 text-sm">{{ number_format($rating, 1) }}</span>

                                                {{-- Menampilkan jumlah ulasan --}}
                                                @if(isset($lapangan->reviews) && $lapangan->reviews->count() > 0)
                                                    <span class="text-slate-600 text-sm ml-2">({{ $lapangan->reviews->count() }} ulasan)</span>
                                                @else
                                                    <span class="text-slate-600 text-sm ml-2">(Belum ada ulasan)</span>
                                                @endif
                                            @endif {{-- Akhir dari if ($lapangan->average_rating > 0) --}}
                                            </div>
                                            {{-- Total Booking --}}
                                            @if(isset($lapangan->bookings_count) && $lapangan->bookings_count > 0)
                                                <p class="text-slate-500 text-xs mb-2">
                                                    <i class="fas fa-calendar-check mr-1 text-indigo-400"></i>
                                                    <span class="font-semibold text-indigo-600">{{ $lapangan->bookings_count }}</span> kali dipesan
                                                </p>
                                            @endif
                                            {{-- Lokasi, Harga, Deskripsi --}}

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
                            {{-- Tampilan Kosong Profesional --}}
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
            {{-- Bagian: Lapangan Pilihan (Featured) --}}
            <section id="lapangan-pilihan" class="py-16 sm:py-24">
                <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-left sm:text-center max-w-3xl mx-auto mb-12">
                        <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Lapangan Pilihan</h2>
                        <p class="mt-4 text-lg text-gray-600">Beberapa lapangan olahraga yang kami rekomendasikan untuk Anda.</p>
                    </div>

                    <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        {{-- Mulai perulangan untuk menampilkan lapangan pilihan --}}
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
                                <div class="p-6 flex-grow flex flex-col relative"> {{-- Ditambahkan 'relative' pada kontainer konten --}}
                                    {{-- Posisi jumlah booking di pojok kanan bawah --}}

                                    <div class="flex-grow">
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="inline-block bg-emerald-100 text-emerald-700 text-xs font-semibold px-2 py-1 rounded-full">{{ $lapangan->type }}</span>
                                            @if(!$lapangan->has_active_jadwal)
                                                <span class="text-rose-600 text-[10px] font-bold uppercase tracking-tighter">Segera Hadir</span>
                                            @endif
                                        </div>
                                        <h3 class="text-xl font-semibold text-slate-900 mb-1 leading-tight">{{ $lapangan->name }}</h3>
                                        <div class="flex items-center text-slate-500 text-[11px] font-bold uppercase tracking-wider mb-3">
                                            <i class="fas fa-map-marker-alt mr-1.5 text-rose-500"></i>
                                            {{ $lapangan->short_alamat }}
                                        </div>
                                        {{-- Bagian untuk menampilkan rating bintang --}}
                                        <div class="flex items-center mb-3"> {{-- Tambahkan margin bawah agar terpisah dari harga --}}
                                            @if ($lapangan->average_rating > 0)
                                                @php
                                                    $rating = $lapangan->average_rating;
                                                    $max_stars = 5;
                                                    $full_stars = floor($rating);
                                                    $decimal_part = $rating - $full_stars;
                                                    $has_half_star = ($decimal_part >= 0.3 && $decimal_part < 0.7); // Menentukan apakah menampilkan setengah bintang
                                                    $empty_stars = $max_stars - $full_stars - ($has_half_star ? 1 : 0);
                                                @endphp

                                                {{-- Menampilkan bintang penuh --}}
                                                @for ($i = 0; $i < $full_stars; $i++)
                                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                                @endfor
                                                {{-- Menampilkan setengah bintang jika ada --}}
                                                @if ($has_half_star)
                                                    <i class="fas fa-star-half-alt text-yellow-400 text-sm"></i>
                                                @endif
                                                {{-- Menampilkan bintang kosong --}}
                                                @for ($i = 0; $i < $empty_stars; $i++)
                                                    <i class="far fa-star text-yellow-400 text-sm"></i>
                                                @endfor
                                                {{-- Menampilkan angka ratingnya --}}
                                                <span class="text-yellow-500 font-semibold ml-1 text-sm">{{ number_format($rating, 1) }}</span>

                                                {{-- Menampilkan jumlah ulasan --}}
                                                @if(isset($lapangan->reviews) && $lapangan->reviews->count() > 0)
                                                    <span class="text-slate-600 text-sm ml-2">({{ $lapangan->reviews->count() }} ulasan)</span>
                                                @else
                                                    <span class="text-slate-600 text-sm ml-2">(Belum ada ulasan)</span>
                                                @endif
                                             @else
                                        {{-- Jika rating adalah 0 atau tidak ada, tampilkan 5 bintang kosong --}}
                                                @for ($i = 0; $i < 5; $i++)
                                                    <i class="far fa-star text-yellow-400 text-sm"></i>
                                                @endfor
                                                <span class="text-slate-600 text-sm ml-2">(Belum ada ulasan)</span>
                                            @endif {{-- Akhir dari if ($lapangan->average_rating > 0) --}}
                                            </div> {{-- Menutup div rating --}}
                                            {{-- Total Booking --}}
                                            @if(isset($lapangan->bookings_count) && $lapangan->bookings_count > 0)
                                                <p class="text-slate-500 text-xs mb-2">
                                                    <i class="fas fa-calendar-check mr-1 text-indigo-400"></i>
                                                    <span class="font-semibold text-indigo-600">{{ $lapangan->bookings_count }}</span> kali dipesan
                                                </p>
                                            @endif
                                            {{-- Lokasi, Harga, Deskripsi --}}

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
                            {{-- Tampilan Kosong Profesional --}}
                            <div class="col-span-full bg-white rounded-lg p-12 text-center border-2 border-dashed border-gray-200">
                                <svg class="mx-auto h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345h5.518a.562.562 0 01.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 21.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.562.562 0 01.321-.988h5.518a.563.563 0 00.475-.345L11.48 3.5z" />
                                </svg>
                                <h3 class="mt-2 text-lg font-medium text-gray-900">Belum Ada Lapangan Pilihan</h3>
                                <p class="mt-1 text-sm text-gray-500">Kami sedang menyiapkan daftar lapangan terbaik untuk Anda. Silakan cek kembali nanti!</p>
                            </div>
                        @endforelse {{-- Akhir dari loop @forelse untuk lapangan pilihan --}}
                    </div>

                    {{-- Tautan ke Halaman Semua Lapangan Pilihan --}}
                    @if($totalFeaturedLapangansCount > 6)
                        <div class="mt-10 text-center">
                            <a href="{{ route('lapangan.featured.index') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Lihat Semua Lapangan Pilihan
                                <svg class="ml-2 -mr-1 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </a>
                        </div>
                    @endif
                </div>


            {{-- Bagian: Lapangan Terbaru (Latest) --}}
            <section class="py-16 sm:py-24">
                <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-left sm:text-center max-w-3xl mx-auto mb-12">
                        <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Baru Bergabung</h2>
                        <p class="mt-4 text-lg text-gray-600">Jelajahi lapangan-lapangan yang baru terdaftar di platform kami.</p>
                    </div>
                    
                    <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        {{-- Mulai perulangan untuk menampilkan lapangan terbaru --}}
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
                                <div class="p-6 flex-grow flex flex-col relative"> {{-- Ditambahkan 'relative' pada kontainer konten --}}
                                    {{-- Posisi jumlah booking di pojok kanan bawah --}}

                                    <div class="flex-grow">
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="inline-block bg-emerald-100 text-emerald-700 text-xs font-semibold px-2 py-1 rounded-full mb-2">{{ $lapangan->type }}</span>
                                            @if(!$lapangan->has_active_jadwal)
                                                <span class="text-rose-600 text-[10px] font-bold uppercase tracking-tighter">Segera Hadir</span>
                                            @endif
                                        </div>
                                        <h3 class="text-xl font-semibold text-slate-900 mb-1 leading-tight">{{ $lapangan->name }}</h3>
                                        <div class="flex items-center text-slate-500 text-[11px] font-bold uppercase tracking-wider mb-3">
                                            <i class="fas fa-map-marker-alt mr-1.5 text-rose-500"></i>
                                            {{ $lapangan->short_alamat }}
                                        </div>
                                        {{-- Bagian untuk menampilkan rating bintang --}}
                                        <div class="flex items-center mb-3"> {{-- Tambahkan margin bawah agar terpisah dari harga --}}
                                            @if ($lapangan->average_rating > 0)
                                                @php
                                                    $rating = $lapangan->average_rating;
                                                    $max_stars = 5;
                                                    $full_stars = floor($rating);
                                                    $decimal_part = $rating - $full_stars;
                                                    $has_half_star = ($decimal_part >= 0.3 && $decimal_part < 0.7); // Menentukan apakah menampilkan setengah bintang
                                                    $empty_stars = $max_stars - $full_stars - ($has_half_star ? 1 : 0);
                                                @endphp

                                                {{-- Menampilkan bintang penuh --}}
                                                @for ($i = 0; $i < $full_stars; $i++)
                                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                                @endfor
                                                {{-- Menampilkan setengah bintang jika ada --}}
                                                @if ($has_half_star)
                                                    <i class="fas fa-star-half-alt text-yellow-400 text-sm"></i>
                                                @endif
                                                {{-- Menampilkan bintang kosong --}}
                                                @for ($i = 0; $i < $empty_stars; $i++)
                                                    <i class="far fa-star text-yellow-400 text-sm"></i>
                                                @endfor
                                                {{-- Menampilkan angka ratingnya --}}
                                                <span class="text-yellow-500 font-semibold ml-1 text-sm">{{ number_format($rating, 1) }}</span>

                                                {{-- Menampilkan jumlah ulasan --}}
                                                @if(isset($lapangan->reviews) && $lapangan->reviews->count() > 0)
                                                    <span class="text-slate-600 text-sm ml-2">({{ $lapangan->reviews->count() }} ulasan)</span>
                                                @else
                                                    <span class="text-slate-600 text-sm ml-2">(Belum ada ulasan)</span>

                                                @endif
                                             @else
                                        {{-- Jika rating adalah 0 atau tidak ada, tampilkan 5 bintang kosong --}}
                                                @for ($i = 0; $i < 5; $i++)
                                                    <i class="far fa-star text-yellow-400 text-sm"></i>
                                                @endfor
                                                <span class="text-slate-600 text-sm ml-2">(Belum ada ulasan)</span>
                                            @endif {{-- Akhir dari if ($lapangan->average_rating > 0) --}}
                                            </div> {{-- Menutup div rating --}}
                                            {{-- Total Booking --}}
                                            @if(isset($lapangan->bookings_count) && $lapangan->bookings_count > 0)
                                                <p class="text-slate-500 text-xs mb-2">
                                                    <i class="fas fa-calendar-check mr-1 text-indigo-400"></i>
                                                    <span class="font-semibold text-indigo-600">{{ $lapangan->bookings_count }}</span> kali dipesan
                                                </p>
                                            @endif
                                            {{-- Lokasi, Harga, Deskripsi --}}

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
                             {{-- Tampilan Kosong Profesional --}}
                            <div class="col-span-full bg-white rounded-lg p-12 text-center border-2 border-dashed border-gray-200">
                                <svg class="mx-auto h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.456 2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456L16.5 14.25l.398 1.197a3.375 3.375 0 002.456 2.456L20.25 18l-1.197.398a3.375 3.375 0 00-2.456 2.456zM16.898 20.553L16.5 21.75l-.398-1.197a3.375 3.375 0 00-2.456-2.456L12.75 18l1.197-.398a3.375 3.375 0 002.456-2.456L16.5 14.25l.398 1.197a3.375 3.375 0 002.456 2.456L20.25 18l-1.197.398a3.375 3.375 0 00-2.456 2.456z" />
                                </svg>
                                <h3 class="mt-2 text-lg font-medium text-gray-900">Belum Ada Lapangan Terbaru</h3>
                                <p class="mt-1 text-sm text-gray-500">Lapangan yang baru terdaftar di platform kami akan muncul di sini.</p>
                            </div>
                        @endforelse {{-- Akhir dari loop @forelse untuk lapangan terbaru --}}
                    </div>
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
