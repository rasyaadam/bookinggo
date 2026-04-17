<x-app-layout>
    {{--
        Recreated Previous Theme: Slate/Emerald
    --}}
    {{-- Section: Lapangan List Header --}}
    <section class="bg-slate-800 text-white py-16 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight leading-tight mb-4">
                Daftar Lapangan Tersedia
            </h1>
            <p class="text-lg md:text-xl text-slate-300 max-w-2xl mx-auto">
                Temukan dan pilih lapangan olahraga favoritmu dari berbagai jenis dan lokasi.
            </p>
        </div>
    </section>




    {{-- Section: Lapangan Grid --}}
    <section class="py-16 sm:py-24 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($lapangans as $lapangan)
                    <div class="flex flex-col bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 {{ !$lapangan->has_active_jadwal ? 'opacity-80' : '' }}">
                        <a href="{{ route('lapangan.show', $lapangan) }}" class="block aspect-video relative">
                            <img src="{{ $lapangan->image_url }}" alt="{{ $lapangan->name }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300 bg-slate-100 {{ !$lapangan->has_active_jadwal ? 'grayscale' : '' }}" loading="lazy" decoding="async">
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
                                            // Menentukan apakah akan menampilkan setengah bintang berdasarkan bagian desimal rating.
                                            // Ambang batas 0.3 hingga 0.7 biasanya digunakan untuk menampilkan ikon setengah bintang.
                                            $has_half_star = ($decimal_part >= 0.3 && $decimal_part < 0.7);
                                            $empty_stars = $max_stars - $full_stars - ($has_half_star ? 1 : 0);
                                        @endphp

                                        {{-- Menampilkan bintang penuh --}}
                                        @for ($i = 0; $i < $full_stars; $i++)
                                            {{-- Menggunakan ikon Font Awesome untuk bintang penuh. Pastikan Font Awesome terpasang. --}}
                                            <i class="fas fa-star text-yellow-400 text-sm"></i>
                                        @endfor

                                        {{-- Menampilkan setengah bintang jika ada --}}
                                        @if ($has_half_star)
                                            {{-- Menggunakan ikon Font Awesome untuk setengah bintang. Pastikan terpasang. --}}
                                            <i class="fas fa-star-half-alt text-yellow-400 text-sm"></i>
                                        @endif

                                        {{-- Menampilkan bintang kosong --}}
                                        @for ($i = 0; $i < $empty_stars; $i++)
                                            {{-- Menggunakan ikon Font Awesome untuk bintang kosong. Pastikan terpasang. --}}
                                            <i class="far fa-star text-yellow-400 text-sm"></i>
                                        @endfor

                                        {{-- Menampilkan angka ratingnya, dibulatkan satu desimal --}}
                                        <span class="text-yellow-500 font-semibold ml-1 text-sm">{{ number_format($rating, 1) }}</span>

                                        {{-- Menampilkan jumlah ulasan jika tersedia --}}
                                        {{-- Catatan: Relasi 'reviews' perlu di-eager load di controller agar ini efisien (misal: with('reviews')).
                                             Jika tidak, ini bisa menyebabkan N+1 query problem.
                                        --}}
                                        @if(isset($lapangan->reviews) && $lapangan->reviews->count() > 0)
                                            <span class="text-slate-600 text-sm ml-2">({{ $lapangan->reviews->count() }} ulasan)</span>
                                        @else
                                            {{-- Jika tidak ada ulasan tapi rating > 0 (jarang terjadi tapi bisa saja), tampilkan ini --}}
                                            <span class="text-slate-600 text-sm ml-2">(Belum ada ulasan)</span>
                                        @endif

                                    @else
                                        {{-- Jika rating adalah 0 atau tidak ada, tampilkan 5 bintang kosong --}}
                                        @for ($i = 0; $i < 5; $i++)
                                            <i class="far fa-star text-yellow-400 text-sm"></i>
                                        @endfor
                                        <span class="text-slate-600 text-sm ml-2">(Belum ada ulasan)</span>
                                    @endif
                                </div>
                                {{-- Total Booking --}}
                                @if(isset($lapangan->bookings_count) && $lapangan->bookings_count > 0)
                                    <p class="text-slate-500 text-xs mb-2">
                                        <i class="fas fa-calendar-check mr-1 text-indigo-400"></i>
                                        <span class="font-semibold text-indigo-600">{{ $lapangan->bookings_count }}</span> kali dipesan
                                    </p>
                                @endif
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
                    <div class="text-center col-span-full text-slate-600 py-12">
                        @if(isset($keyword) && $lapangans->isEmpty())
                            <p>Lapangan tidak ditemukan di wilayah Jawa Tengah</p>
                        @else
                            <p>Tidak ada lapangan yang tersedia saat ini.</p>
                        @endif
                    </div>
                @endforelse
            </div>
            {{-- Tambahkan tautan paginasi di sini --}}
            <div class="mt-8 pt-8"> {{-- Menambahkan margin atas untuk pemisahan --}}
                {{ $lapangans->links() }} {{-- Menampilkan link paginasi --}}
            </div>
        </div>
    </section>

</x-app-layout>
