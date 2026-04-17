<x-owner-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">
            {{ __('Edit Jadwal Rutin') }}
        </h2>
    </x-slot>

    <div class="py-8 px-4 sm:px-6 lg:px-8 bg-gray-50/50 min-h-screen">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 lg:p-10">
                    <div class="flex items-center mb-8">
                        <div class="bg-indigo-600 p-3 rounded-xl shadow-md shadow-indigo-100 mr-4">
                            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-extrabold text-gray-900 tracking-tight">Edit Jadwal</h3>
                            <p class="text-gray-400 font-bold text-[10px] uppercase tracking-widest mt-0.5">Penyesuaian Jam Rutin</p>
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

                    <form action="{{ route('owner.jadwal.updateRutin', $jadwal->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="lapangan_id" value="{{ $selectedLapanganId }}">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="space-y-1.5">
                                <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider ml-1">Lapangan</label>
                                <div class="relative group">
                                    <select name="lapangan_id" class="w-full rounded-xl border-gray-200 py-2.5 px-4 shadow-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 font-bold text-sm text-gray-700 transition-all appearance-none bg-white cursor-pointer group-hover:border-indigo-300">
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

                            <div class="space-y-1.5">
                                <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider ml-1">Hari</label>
                                <div class="relative group">
                                    <select name="hari" class="w-full rounded-xl border-gray-200 py-2.5 px-4 shadow-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 font-bold text-sm text-gray-700 transition-all appearance-none bg-white cursor-pointer group-hover:border-indigo-300">
                                        @foreach($hariTersedia as $key => $name)
                                            <option value="{{ $key }}" {{ $jadwal->hari == $key ? 'selected' : '' }}>{{ $name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-400">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                    </div>
                                </div>
                                @error('hari') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div x-data="{
                            rawHarga: {{ old('harga', intval($jadwal->harga)) }},
                            rawHargaKhusus: '{{ old('harga_khusus', $hargaKhusus ? $hargaKhusus->harga : '') }}',
                            hargaKhususAktif: {{ old('harga_khusus_aktif', $hargaKhusus ? 1 : 0) == 1 ? 'true' : 'false' }},
                            jamMulai: '{{ old('jam_mulai', substr($jadwal->jam_mulai, 0, 5)) }}',
                            jamSelesai: '{{ old('jam_selesai', substr($jadwal->jam_selesai, 0, 5)) }}',
                            hkMulai: '{{ old('harga_khusus_jam_mulai', $hargaKhusus ? substr($hargaKhusus->jam_mulai, 0, 5) : '') }}',
                            hkSelesai: '{{ old('harga_khusus_jam_selesai', $hargaKhusus ? substr($hargaKhusus->jam_selesai, 0, 5) : '') }}',
                            
                            get formattedHarga() {
                                return this.rawHarga ? new Intl.NumberFormat('id-ID').format(this.rawHarga) : '';
                            },
                            get formattedHargaKhusus() {
                                return this.rawHargaKhusus ? new Intl.NumberFormat('id-ID').format(this.rawHargaKhusus) : '';
                            },
                            updateHarga(value) {
                                let numericValue = value.replace(/[^0-9]/g, '');
                                this.rawHarga = numericValue ? parseInt(numericValue) : '';
                                $refs.displayHarga.value = this.formattedHarga;
                            },
                            updateHargaKhusus(value) {
                                let numericValue = value.replace(/[^0-9]/g, '');
                                this.rawHargaKhusus = numericValue ? parseInt(numericValue) : '';
                                $refs.displayHargaKhusus.value = this.formattedHargaKhusus;
                            },
                            getPos(time) {
                                if(!time) return 0;
                                let [h, m] = time.split(':').map(Number);
                                let totalM = h * 60 + m;
                                return (totalM / (24 * 60)) * 100;
                            }
                        }" 
                        x-init="$watch('jamSelesai', value => { if(hargaKhususAktif && !hkSelesai) hkSelesai = value; });
                               $watch('hargaKhususAktif', value => { if(value && !hkSelesai) hkSelesai = jamSelesai; })"
                        class="space-y-6">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="space-y-1.5">
                                    <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider ml-1">Jam Mulai Dasar</label>
                                    <input type="time" name="jam_mulai" x-model="jamMulai" class="w-full rounded-xl border-gray-200 py-2.5 px-4 shadow-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 font-bold text-sm text-gray-800 transition-all hover:border-indigo-300">
                                    @error('jam_mulai') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                                </div>
                                <div class="space-y-1.5">
                                    <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider ml-1">Jam Selesai Dasar</label>
                                    <input type="time" name="jam_selesai" x-model="jamSelesai" class="w-full rounded-xl border-gray-200 py-2.5 px-4 shadow-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 font-bold text-sm text-gray-800 transition-all hover:border-indigo-300">
                                    @error('jam_selesai') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="space-y-1.5">
                                <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider ml-1">Harga Sewa Dasar</label>
                                <div class="relative group">
                                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 font-black text-sm">Rp</span>
                                    <input type="text" x-ref="displayHarga" :value="formattedHarga" @input="updateHarga($event.target.value)" placeholder="100.000" class="w-full pl-10 pr-4 rounded-xl border-gray-200 py-2.5 shadow-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 font-black text-gray-900 text-base transition-all hover:border-indigo-300">
                                    <input type="hidden" name="harga" :value="rawHarga">
                                </div>
                                @error('harga') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- STRATEGI HARGA KHUSUS --}}
                            <div class="pt-4 border-t border-gray-100">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 bg-violet-100 rounded-xl flex items-center justify-center text-violet-600 shadow-sm border border-violet-200">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                        </div>
                                        <p class="text-xs font-black text-gray-900 uppercase tracking-widest">Strategi Harga Khusus</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" x-model="hargaKhususAktif" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-violet-600"></div>
                                    </label>
                                    <input type="hidden" name="harga_khusus_aktif" :value="hargaKhususAktif ? '1' : '0'">
                                </div>

                                <div x-show="hargaKhususAktif" x-cloak
                                    x-transition:enter="transition ease-out duration-300"
                                    x-transition:enter-start="opacity-0 translate-y-3"
                                    class="bg-violet-50/50 border-2 border-violet-100 rounded-2xl p-6 space-y-6">
                                    
                                    {{-- Visual Timeline Preview --}}
                                    <div class="space-y-3">
                                        <div class="flex justify-between items-center">
                                            <p class="text-[10px] font-black text-violet-600 uppercase tracking-widest">Pricing Timeline</p>
                                            <p class="text-[9px] text-violet-400 font-bold italic uppercase tracking-tighter">00:00 — 24:00</p>
                                        </div>
                                        <div class="relative h-5 bg-gray-200 rounded-full overflow-hidden border border-gray-300/30 shadow-inner">
                                            <div class="absolute h-full bg-indigo-400/70 transition-all duration-500"
                                                :style="`left: ${getPos(jamMulai)}%; width: ${getPos(jamSelesai) - getPos(jamMulai)}%`"
                                                title="Operasional Dasar"></div>
                                            
                                            <div class="absolute h-full bg-violet-600 shadow-[0_0_15px_rgba(139,92,246,0.4)] transition-all duration-500 flex items-center justify-center"
                                                :style="`left: ${getPos(hkMulai)}%; width: ${getPos(hkSelesai) - getPos(hkMulai)}%`"
                                                x-show="hkMulai && hkSelesai">
                                                <div class="w-[1px] h-4 bg-white/30 animate-pulse"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-[9px] font-black text-violet-500 mb-1.5 uppercase tracking-widest ml-1">Mulai Jam</label>
                                            <input type="time" name="harga_khusus_jam_mulai" x-model="hkMulai"
                                                class="w-full rounded-xl border-violet-200 bg-white py-2.5 px-4 shadow-sm focus:ring-4 focus:ring-violet-400/20 focus:border-violet-500 font-bold text-sm text-gray-700 transition-all">
                                        </div>
                                        <div>
                                            <label class="block text-[9px] font-black text-violet-500 mb-1.5 uppercase tracking-widest ml-1">Sampai Jam</label>
                                            <input type="time" name="harga_khusus_jam_selesai" x-model="hkSelesai"
                                                class="w-full rounded-xl border-violet-200 bg-white py-2.5 px-4 shadow-sm focus:ring-4 focus:ring-violet-400/20 focus:border-violet-500 font-bold text-sm text-gray-700 transition-all">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-[9px] font-black text-violet-500 mb-1.5 uppercase tracking-widest ml-1">Nominal Harga Khusus (Rp)</label>
                                        <div class="relative">
                                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-violet-400 font-bold text-sm">Rp</span>
                                            <input type="text" x-ref="displayHargaKhusus" :value="formattedHargaKhusus"
                                                @input="updateHargaKhusus($event.target.value)"
                                                placeholder="0"
                                                class="w-full pl-10 pr-4 rounded-xl border-violet-200 bg-white py-3 shadow-sm focus:ring-4 focus:ring-violet-400/20 focus:border-violet-500 font-black text-base text-gray-900 transition-all uppercase">
                                            <input type="hidden" name="harga_khusus" :value="rawHargaKhusus">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-[9px] font-black text-violet-500 mb-1.5 uppercase tracking-widest ml-1">Label Strategi <span class="font-normal text-violet-400 normal-case">(Opsional)</span></label>
                                        <input type="text" name="harga_khusus_label" value="{{ old('harga_khusus_label', $hargaKhusus ? $hargaKhusus->label : '') }}"
                                            placeholder="Misal: Prime Time / Malam"
                                            class="w-full rounded-xl border-violet-200 bg-white py-2.5 px-4 shadow-sm focus:ring-4 focus:ring-violet-400/20 focus:border-violet-500 text-sm font-bold text-gray-700 transition-all">
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-6 border-t border-gray-50">
                                <a href="{{ route('owner.jadwal.index', ['lapangan_id' => $selectedLapanganId]) }}" class="inline-flex items-center justify-center px-10 py-3 bg-gray-100 hover:bg-gray-200 text-gray-500 text-[10px] font-black uppercase tracking-widest rounded-xl transition-all duration-200 transform active:scale-95">
                                    Batal
                                </a>
                                <button type="submit" class="inline-flex items-center justify-center px-10 py-3 bg-indigo-600 hover:bg-indigo-700 text-white text-[10px] font-black uppercase tracking-widest rounded-xl shadow-xl shadow-indigo-100 transition-all duration-200 transform active:scale-95">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-owner-layout>
