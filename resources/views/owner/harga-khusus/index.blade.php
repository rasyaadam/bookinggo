<x-owner-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Harga Khusus (Dynamic Pricing)
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Page Intro --}}
            <div class="bg-gradient-to-r from-violet-600 via-indigo-600 to-blue-600 rounded-[2rem] p-8 text-white shadow-2xl shadow-indigo-200/50 relative overflow-hidden">
                <div class="absolute -right-12 -top-12 w-64 h-64 bg-white/5 rounded-full"></div>
                <div class="absolute -right-4 -bottom-8 w-40 h-40 bg-white/10 rounded-full"></div>
                <div class="relative z-10 flex flex-col md:flex-row md:items-center gap-6">
                    <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center flex-shrink-0 shadow-lg">
                        <i class="fas fa-tags text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-black tracking-tight mb-1">Dynamic Pricing</h1>
                        <p class="text-indigo-200 text-sm font-medium leading-relaxed max-w-2xl">
                            Tetapkan harga berbeda untuk jam-jam tertentu. Contoh: harga <span class="text-white font-bold">Prime Time malam</span> lebih tinggi dari <span class="text-white font-bold">harga pagi</span>. 
                            Harga ini akan otomatis diterapkan ke setiap slot booking pelanggan.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Alert Messages --}}
            @if(session('success'))
                <div class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl shadow-sm">
                    <i class="fas fa-check-circle text-emerald-500 text-lg flex-shrink-0"></i>
                    <p class="text-sm font-semibold">{{ session('success') }}</p>
                </div>
            @endif
            @if($errors->any())
                <div class="flex items-start gap-3 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl shadow-sm">
                    <i class="fas fa-exclamation-circle text-rose-500 text-lg flex-shrink-0 mt-0.5"></i>
                    <ul class="text-sm font-medium list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Lapangan Selector --}}
            @if($lapangans->count() > 1)
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                <form method="GET" action="{{ route('owner.harga-khusus.index') }}">
                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Pilih Lapangan:</label>
                    <div class="flex gap-3">
                        <select name="lapangan_id" onchange="this.form.submit()"
                            class="flex-1 rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            @foreach($lapangans as $lap)
                                <option value="{{ $lap->id }}" {{ $selectedLapanganId == $lap->id ? 'selected' : '' }}>
                                    {{ $lap->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>
            @endif

            @if($selectedLapangan)
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

                {{-- === FORM TAMBAH ATURAN === --}}
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-[1.75rem] border border-slate-100 shadow-lg shadow-slate-100/50 overflow-hidden sticky top-24">
                        <div class="bg-gradient-to-r from-slate-800 to-slate-900 px-6 py-5">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-white/10 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-plus text-white text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Lapangan</p>
                                    <h3 class="text-white font-black text-base leading-tight">{{ $selectedLapangan->name }}</h3>
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('owner.harga-khusus.store') }}" method="POST" class="p-6 space-y-4">
                            @csrf
                            <input type="hidden" name="lapangan_id" value="{{ $selectedLapangan->id }}">

                            {{-- Hari --}}
                            <div>
                                <label class="block text-xs font-black text-slate-600 uppercase tracking-widest mb-1.5">Hari</label>
                                <select name="hari" required
                                    class="w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                    <option value="">— Pilih Hari —</option>
                                    @foreach($semuaHari as $key => $nama)
                                        <option value="{{ $key }}" {{ old('hari') == $key ? 'selected' : '' }}>{{ $nama }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Jam Berlaku --}}
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-black text-slate-600 uppercase tracking-widest mb-1.5">Dari Jam</label>
                                    <input type="time" name="jam_mulai" value="{{ old('jam_mulai') }}" required
                                        class="w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-black text-slate-600 uppercase tracking-widest mb-1.5">Sampai Jam</label>
                                    <input type="time" name="jam_selesai" value="{{ old('jam_selesai') }}" required
                                        class="w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                </div>
                            </div>

                            {{-- Harga --}}
                            <div>
                                <label class="block text-xs font-black text-slate-600 uppercase tracking-widest mb-1.5">Harga per Jam (Rp)</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm font-bold">Rp</span>
                                    <input type="number" name="harga" value="{{ old('harga') }}" min="1000" step="1000" required
                                        placeholder="150000"
                                        class="w-full pl-10 rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                </div>
                            </div>

                            {{-- Label / Nama Aturan --}}
                            <div>
                                <label class="block text-xs font-black text-slate-600 uppercase tracking-widest mb-1.5">Label <span class="font-normal text-slate-400">(Opsional)</span></label>
                                <input type="text" name="label" value="{{ old('label') }}" maxlength="100"
                                    placeholder="misal: Prime Time, Harga Pagi, Weekend"
                                    class="w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            </div>

                            {{-- Info Box --}}
                            <div class="bg-amber-50 border border-amber-100 rounded-xl p-3 text-xs text-amber-800">
                                <i class="fas fa-lightbulb text-amber-500 mr-1"></i>
                                Harga ini akan <strong>menggantikan</strong> harga jadwal reguler untuk slot jam yang masuk dalam rentang yang ditentukan.
                            </div>

                            <button type="submit"
                                class="w-full py-3 bg-gradient-to-r from-indigo-600 to-violet-600 text-white font-black text-sm rounded-xl shadow-lg shadow-indigo-200 hover:from-indigo-700 hover:to-violet-700 transition-all active:scale-[0.98] tracking-wide">
                                <i class="fas fa-plus mr-2"></i> Tambah Aturan Harga
                            </button>
                        </form>
                    </div>
                </div>

                {{-- === DAFTAR ATURAN === --}}
                <div class="lg:col-span-3 space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-black text-slate-800">Daftar Aturan Harga</h2>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-100 px-3 py-1.5 rounded-full">
                            {{ $hargaKhususList->count() }} Aturan
                        </span>
                    </div>

                    @forelse($hargaKhususList as $aturan)
                    @php
                        $hariLabel = $semuaHari[$aturan->hari] ?? ucfirst($aturan->hari);
                        $warnaBadge = match($aturan->hari) {
                            'sabtu', 'minggu' => 'bg-violet-100 text-violet-700 border-violet-200',
                            'jumat'           => 'bg-amber-100 text-amber-700 border-amber-200',
                            default           => 'bg-sky-100 text-sky-700 border-sky-200',
                        };
                    @endphp
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow p-5 flex items-center gap-4
                        {{ !$aturan->is_active ? 'opacity-50' : '' }}">

                        {{-- Hari Badge --}}
                        <div class="flex-shrink-0">
                            <span class="inline-flex items-center px-3 py-1.5 rounded-xl border text-[10px] font-black uppercase tracking-widest {{ $warnaBadge }}">
                                {{ $hariLabel }}
                            </span>
                        </div>

                        {{-- Detail --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-sm font-black text-slate-800">
                                    {{ substr($aturan->jam_mulai, 0, 5) }} – {{ substr($aturan->jam_selesai, 0, 5) }}
                                </span>
                                @if($aturan->label)
                                <span class="text-[10px] font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-full">{{ $aturan->label }}</span>
                                @endif
                                @if(!$aturan->is_active)
                                <span class="text-[10px] font-bold text-rose-500 bg-rose-50 border border-rose-100 px-2 py-0.5 rounded-full">NONAKTIF</span>
                                @endif
                            </div>
                            <p class="text-2xl font-black text-indigo-600 tracking-tight leading-none mt-1">
                                Rp {{ number_format($aturan->harga, 0, ',', '.') }}
                                <span class="text-sm font-medium text-slate-400 tracking-normal">/ jam</span>
                            </p>
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-2 flex-shrink-0">
                            {{-- Toggle --}}
                            <form action="{{ route('owner.harga-khusus.toggle', $aturan) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" title="{{ $aturan->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"
                                    class="w-9 h-9 rounded-xl flex items-center justify-center transition-all
                                    {{ $aturan->is_active
                                        ? 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100 border border-emerald-200'
                                        : 'bg-slate-100 text-slate-400 hover:bg-slate-200 border border-slate-200' }}">
                                    <i class="fas {{ $aturan->is_active ? 'fa-toggle-on' : 'fa-toggle-off' }} text-lg"></i>
                                </button>
                            </form>

                            {{-- Delete --}}
                            <form action="{{ route('owner.harga-khusus.destroy', $aturan) }}" method="POST"
                                onsubmit="return confirm('Hapus aturan harga ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Hapus"
                                    class="w-9 h-9 rounded-xl flex items-center justify-center bg-rose-50 text-rose-500 hover:bg-rose-100 border border-rose-200 transition-all">
                                    <i class="fas fa-trash-alt text-sm"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="bg-white rounded-[2rem] border-2 border-dashed border-slate-200 p-16 text-center">
                        <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-tags text-slate-300 text-2xl"></i>
                        </div>
                        <h3 class="text-slate-700 font-black text-lg mb-1">Belum Ada Aturan Harga</h3>
                        <p class="text-slate-400 text-sm font-medium max-w-xs mx-auto">
                            Tambahkan aturan di sebelah kiri untuk menetapkan harga berbeda pada waktu tertentu.
                        </p>
                    </div>
                    @endforelse

                    {{-- Previsualisasi --}}
                    @if($hargaKhususList->isNotEmpty())
                    <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl p-5 mt-6">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">
                            <i class="fas fa-info-circle mr-1 text-indigo-400"></i> Cara Kerja
                        </p>
                        <p class="text-slate-300 text-xs leading-relaxed">
                            Ketika pelanggan memilih slot jam yang <strong class="text-white">masuk dalam rentang aturan di atas</strong>,
                            sistem akan otomatis menggunakan <strong class="text-white">harga khusus</strong> tersebut sebagai harga slot tersebut.
                            Slot yang tidak ter-cover oleh aturan manapun akan menggunakan
                            <strong class="text-indigo-300">harga jadwal reguler</strong>.
                        </p>
                    </div>
                    @endif
                </div>
            </div>
            @else
            <div class="text-center py-20">
                <i class="fas fa-store text-slate-200 text-6xl mb-4 block"></i>
                <p class="text-slate-500 font-bold">Anda belum memiliki lapangan. Tambahkan lapangan terlebih dahulu.</p>
            </div>
            @endif

        </div>
    </div>
</x-owner-layout>
