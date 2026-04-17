<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Semua Lapangan Pilihan') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <h1 class="text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl">Daftar Lengkap Lapangan Pilihan</h1>
                <p class="mt-4 text-xl text-gray-600">Temukan semua lapangan olahraga terbaik yang kami rekomendasikan.</p>
            </div>

            <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($lapangans as $lapangan)
                    <div class="flex flex-col bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
                        <a href="{{ route('lapangan.show', $lapangan) }}" class="block aspect-video">
                            <img src="{{ $lapangan->image_url }}" alt="{{ $lapangan->name }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                        </a>
                        <div class="p-6 flex-grow flex flex-col">
                            <div class="flex-grow">
                                <span class="inline-block bg-emerald-100 text-emerald-700 text-xs font-semibold px-2 py-1 rounded-full mb-2">{{ $lapangan->type }}</span>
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
                                <a href="{{ route('lapangan.show', $lapangan) }}" class="flex-1 text-center bg-slate-200 text-slate-800 py-2.5 px-4 rounded-lg hover:bg-slate-300 transition font-semibold">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-lg p-12 text-center border-2 border-dashed border-gray-200">
                        <svg class="mx-auto h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345h5.518a.562.562 0 01.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 21.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.562.562 0 01.321-.988h5.518a.563.563 0 00.475-.345L11.48 3.5z" />
                        </svg>
                        <h3 class="mt-2 text-lg font-medium text-gray-900">Tidak Ada Lapangan Pilihan</h3>
                        <p class="mt-1 text-sm text-gray-500">Belum ada lapangan yang ditandai sebagai pilihan saat ini.</p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination Links --}}
            <div class="mt-10">
                {{ $lapangans->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
