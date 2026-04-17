<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pilih Lapangan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Session Messages --}}
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 border border-green-300 rounded-md">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-700 border border-red-300 rounded-md">
                    {{ session('error') }}
                </div>
            @endif

            <h1 class="text-4xl font-extrabold text-gray-900 mb-8 text-center">Pilih Lapangan Favoritmu</h1>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @forelse ($lapangans as $lapangan)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100 transform hover:scale-105 transition-transform duration-200 ease-in-out {{ !$lapangan->has_active_jadwal ? 'opacity-75' : '' }}">
                        <div class="h-48 bg-slate-100 overflow-hidden relative">
                            <img class="w-full h-full object-cover object-center transition-transform duration-500 hover:scale-110 {{ !$lapangan->has_active_jadwal ? 'grayscale' : '' }}" src="{{ $lapangan->image_url }}" alt="{{ $lapangan->name }}" loading="lazy">
                            @if(!$lapangan->has_active_jadwal)
                                <div class="absolute inset-0 bg-black/30 flex items-center justify-center">
                                    <span class="bg-rose-600 text-white text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-[0.2em] shadow-lg">Belum Ada Jadwal</span>
                                </div>
                            @endif
                        </div>
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="font-extrabold text-xl text-gray-900 truncate">{{ $lapangan->name }}</h3>
                                @if(!$lapangan->has_active_jadwal)
                                    <span class="bg-amber-100 text-amber-700 text-[9px] font-bold px-2 py-0.5 rounded-full uppercase">Segera Hadir</span>
                                @endif
                            </div>
                            <p class="text-sm text-gray-600 mb-1">Jenis: <span class="font-semibold text-gray-800">{{ $lapangan->type }}</span></p>
                            <p class="text-sm text-gray-600 mb-4 truncate">Owner: <span class="font-semibold text-gray-800">{{ $lapangan->owner->name ?? 'N/A' }}</span></p>
                            <p class="text-gray-700 text-base mb-4 line-clamp-2">{{ Str::limit($lapangan->description, 100) }}</p>
                            <div class="flex items-center justify-between mt-4">
                                <span class="text-indigo-700 font-bold text-lg">Rp {{ number_format($lapangan->price_per_hour, 0, ',', '.') }}/jam</span>
                                @if($lapangan->has_active_jadwal)
                                    <a href="{{ route('booking.show', $lapangan->id) }}" class="bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-bold py-2 px-5 rounded-full shadow-md transition duration-150 ease-in-out flex items-center">
                                        <i class="fas fa-calendar-alt mr-2"></i> Booking
                                    </a>
                                @else
                                    <button disabled class="bg-gray-200 text-gray-500 font-bold py-2 px-4 rounded-full flex items-center cursor-not-allowed">
                                        <i class="fas fa-clock mr-2"></i> Belum Tersedia
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-blue-50 border border-blue-200 text-blue-700 px-6 py-10 rounded-lg text-center shadow-inner">
                        <i class="fas fa-info-circle fa-3x mb-4 text-blue-400"></i>
                        <p class="text-xl font-semibold mb-2">Belum ada lapangan aktif yang tersedia saat ini.</p>
                        <p class="text-md">Mohon maaf, silakan coba lagi nanti atau hubungi admin jika ada pertanyaan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
