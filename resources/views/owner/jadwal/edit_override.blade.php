<x-owner-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">
            {{ __('Edit Pengecualian Jadwal') }}
        </h2>
    </x-slot>

    <div class="py-8 px-4 sm:px-6 lg:px-8 bg-gray-50/50 min-h-screen">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 lg:p-10">
                    <div class="flex items-center mb-8">
                        <div class="bg-orange-500 p-3 rounded-xl shadow-md shadow-orange-100 mr-4">
                            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-extrabold text-gray-900 tracking-tight">Edit Pengecualian</h3>
                            <p class="text-gray-400 font-bold text-[10px] uppercase tracking-widest mt-0.5">Jadwal Khusus / Libur</p>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="mb-6 p-3 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-xl flex items-center animate-fade-in text-xs">
                            <svg class="h-4 w-4 mr-2 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="font-bold">{{ session('success') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('owner.jadwal.updateOverride', $override->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="lapangan_id" value="{{ $selectedLapanganId }}">

                        <div class="space-y-1.5">
                            <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider ml-1">Lapangan</label>
                            <div class="relative group">
                                <select name="lapangan_id" class="w-full rounded-xl border-gray-200 py-2.5 px-4 shadow-sm focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 font-bold text-sm text-gray-700 transition-all appearance-none bg-white cursor-pointer group-hover:border-orange-300">
                                    @foreach($lapangans as $lapangan)
                                        <option value="{{ $lapangan->id }}" {{ $selectedLapanganId == $lapangan->id ? 'selected' : '' }}>
                                            {{ $lapangan->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-400">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                </div>
                            </div>
                            @error('lapangan_id') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5" x-data="{ startDate: '{{ old('start_date', $override->start_date?->format('Y-m-d') ?? $override->date) }}' }">
                            <div class="space-y-1.5">
                                <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider ml-1">Mulai</label>
                                <input type="date" name="start_date" x-model="startDate" class="w-full rounded-xl border-gray-200 py-2.5 px-4 shadow-sm focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 font-bold text-sm text-gray-800 transition-all hover:border-orange-300 @error('start_date') border-rose-500 @enderror" required>
                                @error('start_date') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider ml-1">Selesai</label>
                                <input type="date" name="end_date" :min="startDate" value="{{ old('end_date', $override->end_date?->format('Y-m-d') ?? $override->date) }}" class="w-full rounded-xl border-gray-200 py-2.5 px-4 shadow-sm focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 font-bold text-sm text-gray-800 transition-all hover:border-orange-300 @error('end_date') border-rose-500 @enderror" required>
                                @error('end_date') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div x-data="{ overrideStatus: '{{ old('status', $override->status) }}' }" class="space-y-6">
                            <div class="space-y-1.5">
                                <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider ml-1">Status</label>
                                <div class="relative group">
                                    <select name="status" x-model="overrideStatus" class="w-full rounded-xl border-gray-200 py-2.5 px-4 shadow-sm focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 font-bold text-sm text-gray-700 transition-all appearance-none bg-white cursor-pointer group-hover:border-orange-300">
                                        <option value="unavailable" {{ $override->status == 'unavailable' ? 'selected' : '' }}>Tutup</option>
                                        <option value="available" {{ $override->status == 'available' ? 'selected' : '' }}>Jam Khusus</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-400">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                    </div>
                                </div>
                                @error('status') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 animate-fade-in" x-show="overrideStatus === 'available'">
                                <div class="space-y-1.5">
                                    <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider ml-1">Jam Mulai</label>
                                    <input type="time" name="jam_mulai" value="{{ old('jam_mulai', substr($override->jam_mulai, 0, 5)) }}" class="w-full rounded-xl border-gray-200 py-2.5 px-4 shadow-sm focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 font-bold text-sm text-gray-800 transition-all">
                                    @error('jam_mulai') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                                </div>
                                <div class="space-y-1.5">
                                    <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider ml-1">Jam Selesai</label>
                                    <input type="time" name="jam_selesai" value="{{ old('jam_selesai', substr($override->jam_selesai, 0, 5)) }}" class="w-full rounded-xl border-gray-200 py-2.5 px-4 shadow-sm focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 font-bold text-sm text-gray-800 transition-all">
                                    @error('jam_selesai') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider ml-1">Keterangan</label>
                            <textarea name="description" placeholder="Alasan libur..." class="w-full rounded-xl border-gray-200 py-2.5 px-4 shadow-sm focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 font-bold text-sm text-gray-800 transition-all hover:border-orange-300" rows="2">{{ old('description', $override->description) }}</textarea>
                            @error('description') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4">
                            <a href="{{ route('owner.jadwal.index', ['lapangan_id' => $selectedLapanganId]) }}" class="inline-flex items-center justify-center px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-bold rounded-xl transition-all duration-200 order-2 sm:order-1">
                                Batal
                            </a>
                            <button type="submit" class="inline-flex items-center justify-center px-8 py-2.5 bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold rounded-xl shadow-lg shadow-orange-100 transition-all duration-200 transform active:scale-95 order-1 sm:order-2">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-owner-layout>
