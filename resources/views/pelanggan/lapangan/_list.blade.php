@forelse($lapangans as $lapangan)
    <div class="flex flex-col bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 {{ !$lapangan->has_active_jadwal ? 'opacity-80' : '' }}">
        <a href="{{ route('lapangan.show', $lapangan) }}" class="block aspect-video overflow-hidden relative">
            <img src="{{ $lapangan->image_url }}" alt="{{ $lapangan->name }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300 {{ !$lapangan->has_active_jadwal ? 'grayscale' : '' }}">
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
                <h3 class="text-xl font-semibold text-slate-900 mb-2 truncate max-w-[200px]">{{ $lapangan->name }}</h3>
                <p class="text-slate-800 font-bold text-lg mb-4">
                    Rp {{ number_format($lapangan->price_per_hour, (int) $lapangan->price_per_hour == $lapangan->price_per_hour ? 0 : 2, ',', '.') }}
                    <span class="text-sm font-normal text-slate-600">/ jam</span>
                </p>
            </div>
            <div class="mt-4 flex space-x-2">
                <a href="{{ route('lapangan.show', $lapangan) }}" class="flex-1 text-center bg-gray-200 text-gray-800 py-2.5 px-4 rounded-lg hover:bg-gray-300 transition font-semibold text-sm">
                    {{ $lapangan->has_active_jadwal ? 'Detail' : 'Jadwal Belum Ada' }}
                </a>
                @if($lapangan->has_active_jadwal)
                    <a href="{{ route('booking.create', $lapangan) }}" class="flex-1 text-center bg-emerald-500 text-white py-2.5 px-4 rounded-lg hover:bg-emerald-600 transition font-semibold text-sm">
                        Booking Sekarang
                    </a>
                @else
                    <button disabled class="flex-1 text-center bg-slate-300 text-slate-500 py-2.5 px-4 rounded-lg cursor-not-allowed font-semibold text-sm">
                        Belum Tersedia
                    </button>
                @endif
            </div>
        </div>
    </div>
@empty
    <p class="text-center col-span-full text-slate-600 py-12">Tidak ada lapangan yang tersedia saat ini.</p>
@endforelse
