<x-app-layout>
    {{-- Section: Search Results Header --}}
    <section class="bg-slate-800 text-white py-16 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight leading-tight mb-4">
                Hasil Pencarian untuk: &quot;{{ $searchQuery }}&quot;
            </h1>
            <p class="text-lg text-slate-300 max-w-2xl mx-auto">
                {{ count($lapangans) }} lapangan ditemukan.
            </p>
        </div>
    </section>

    {{-- Section: Lapangan Grid --}}
    <section class="py-16 sm:py-24 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($lapangans as $lapangan)
                    <div class="flex flex-col bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 {{ !$lapangan->has_active_jadwal ? 'opacity-80' : '' }}">
                        <div class="aspect-video bg-slate-100 relative">
                            <img src="{{ $lapangan->image_url }}" alt="{{ $lapangan->name }}" class="w-full h-full object-cover {{ !$lapangan->has_active_jadwal ? 'grayscale' : '' }}" loading="lazy">
                            @if(!$lapangan->has_active_jadwal)
                                <div class="absolute inset-0 bg-black/20 flex items-center justify-center">
                                    <span class="bg-rose-600 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">Belum Ada Jadwal</span>
                                </div>
                            @endif
                        </div>
                        <div class="p-6 flex-grow flex flex-col">
                            <div class="flex-grow">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="inline-block bg-emerald-100 text-emerald-700 text-xs font-semibold px-2 py-1 rounded-full uppercase tracking-widest">{{ $lapangan->type }}</span>
                                    @if(!$lapangan->has_active_jadwal)
                                        <span class="text-rose-600 text-[10px] font-bold uppercase tracking-tighter">Segera Hadir</span>
                                    @endif
                                </div>
                                <h3 class="text-xl font-semibold text-slate-900 mb-2">{{ $lapangan->name }}</h3>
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
                    <div class="text-center col-span-full py-12">
                        <h3 class="text-xl font-semibold text-slate-800">Tidak ada hasil</h3>
                        <p class="text-slate-600 mt-2">Coba gunakan kata kunci pencarian yang lain.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

</x-app-layout>
