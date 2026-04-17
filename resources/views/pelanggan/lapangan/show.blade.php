<x-app-layout>
    <div x-data="{ activeTab: 'description' }" class="bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid lg:grid-cols-3 gap-12">

                {{-- Left Column: Image & Details --}}
                <div class="lg:col-span-2 space-y-8">
                    {{-- Header Title --}}
                    <div>
                        <span class="inline-block px-3 py-1 bg-indigo-50 text-indigo-700 text-xs font-bold rounded-lg mb-3 tracking-wide uppercase">{{ $lapangan->type }}</span>
                        <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 tracking-tight">
                            {{ $lapangan->name }}
                        </h1>
                        @if ($lapangan->owner)
                            <div class="mt-4 flex items-center gap-3 bg-slate-50 p-3 rounded-2xl border border-slate-100 inline-flex shadow-sm">
                                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center border border-slate-200 shadow-sm">
                                    <span class="text-sm font-black text-indigo-600 uppercase">{{ substr($lapangan->owner->name, 0, 1) }}</span>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none mb-1">Dikelola Oleh</p>
                                    <a href="{{ route('venue.owner.show', $lapangan->owner->id) }}" class="text-sm font-bold text-slate-900 hover:text-indigo-600 transition-colors flex items-center gap-1">
                                        {{ $lapangan->owner->name }}
                                        <svg class="w-4 h-4 text-sky-500" fill="currentColor" viewBox="0 0 24 24"><path d="M23,12L20.56,9.22L20.9,5.54L17.29,4.72L15.4,1.54L12,3L8.6,1.54L6.71,4.72L3.1,5.53L3.44,9.21L1,12L3.44,14.78L3.1,18.47L6.71,19.29L8.6,22.47L12,21L15.4,22.46L17.29,19.28L20.9,18.46L20.56,14.78L23,12M10,17L6,13L7.41,11.59L10,14.17L16.59,7.58L18,9L10,17Z"/></svg>
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    {{-- Main Image --}}
                    <div class="w-full max-h-[500px] overflow-hidden bg-slate-100 rounded-2xl border border-slate-100 shadow-lg">
                        <img src="{{ $lapangan->image_url }}" 
                             alt="Foto {{ $lapangan->name }}" 
                             class="w-full h-full object-cover"
                             loading="lazy" decoding="async">
                    </div>

                    {{-- Tabs Navigation --}}
                    <div class="border-b border-gray-100 mb-8 overflow-x-auto">
                        <nav class="-mb-px flex space-x-6 sm:space-x-10 scrollbar-hide" aria-label="Tabs">
                            <button @click="activeTab = 'description'"
                                    :class="activeTab === 'description' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300 font-medium'"
                                    class="whitespace-nowrap py-4 px-1 border-b-2 text-sm transition-all duration-300 flex items-center gap-2">
                                <i class="fas fa-align-left text-xs opacity-70"></i>
                                Deskripsi
                            </button>
                            <button @click="activeTab = 'facilities'"
                                    :class="activeTab === 'facilities' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300 font-medium'"
                                    class="whitespace-nowrap py-4 px-1 border-b-2 text-sm transition-all duration-300 flex items-center gap-2">
                                <i class="fas fa-concierge-bell text-xs opacity-70"></i>
                                Fasilitas
                            </button>
                            <button @click="activeTab = 'gallery'"
                                    :class="activeTab === 'gallery' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300 font-medium'"
                                    class="whitespace-nowrap py-4 px-1 border-b-2 text-sm transition-all duration-300 flex items-center gap-2">
                                <i class="fas fa-images text-xs opacity-70"></i>
                                Galeri
                            </button>
                            <button @click="activeTab = 'location'"
                                    :class="activeTab === 'location' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300 font-medium'"
                                    class="whitespace-nowrap py-4 px-1 border-b-2 text-sm transition-all duration-300 flex items-center gap-2">
                                <i class="fas fa-map-marker-alt text-xs opacity-70"></i>
                                Lokasi
                            </button>
                            <button @click="activeTab = 'reviews'"
                                    :class="activeTab === 'reviews' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300 font-medium'"
                                    class="whitespace-nowrap py-4 px-1 border-b-2 text-sm transition-all duration-300 flex items-center gap-2">
                                <i class="fas fa-star text-xs opacity-70"></i>
                                Ulasan ({{ $lapangan->reviews->count() }})
                            </button>
                        </nav>
                    </div>

                    {{-- Tab Content --}}
                    <div class="prose prose-indigo max-w-none text-slate-600">
                        {{-- Description Tab --}}
                        <div x-show="activeTab === 'description'" 
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 translate-y-4"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="space-y-4">
                            <h3 class="text-xl font-black text-slate-900 mb-4 flex items-center gap-2">
                                <span class="w-1.5 h-6 bg-indigo-600 rounded-full"></span>
                                Tentang Lapangan
                            </h3>
                            <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 leading-relaxed text-slate-700">
                                {!! nl2br(e($lapangan->description)) !!}
                            </div>
                        </div>

                        {{-- Facilities Tab --}}
                        <div x-show="activeTab === 'facilities'" 
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 translate-y-4"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="space-y-6">
                            <h3 class="text-xl font-black text-slate-900 mb-6 flex items-center gap-2">
                                <span class="w-1.5 h-6 bg-indigo-600 rounded-full"></span>
                                Fasilitas yang Tersedia
                            </h3>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                                @php
                                    $facilityIcons = [
                                        'Toilet' => 'fa-restroom',
                                        'Kamar Ganti' => 'fa-tshirt',
                                        'Musholla' => 'fa-mosque',
                                        'Kantin' => 'fa-utensils',
                                        'Parkir' => 'fa-parking',
                                        'WiFi' => 'fa-wifi',
                                        'Sewa Alat' => 'fa-equipment',
                                    ];
                                    $facilities = $lapangan->fasilitas ?? ['Toilet & Kamar Ganti', 'Musholla', 'Kantin', 'Area Parkir Luas'];
                                @endphp
                                @foreach($facilities as $item)
                                    <div class="flex items-center gap-3 p-4 bg-white rounded-2xl border border-slate-100 shadow-sm hover:border-indigo-200 hover:shadow-md transition-all group">
                                        @php
                                            $icon = 'fa-check-circle';
                                            foreach($facilityIcons as $key => $val) {
                                                if(stripos($item, $key) !== false) {
                                                    $icon = $val;
                                                    break;
                                                }
                                            }
                                        @endphp
                                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
                                            <i class="fas {{ $icon }}"></i>
                                        </div>
                                        <span class="text-sm font-bold text-slate-700">{{ $item }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Gallery Tab --}}
                        <div x-show="activeTab === 'gallery'" 
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 translate-y-4"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="space-y-6">
                            <h3 class="text-xl font-black text-slate-900 mb-6 flex items-center gap-2">
                                <span class="w-1.5 h-6 bg-indigo-600 rounded-full"></span>
                                Dokumentasi & Galeri
                            </h3>

                            @if($lapangan->images && count($lapangan->images) > 0)
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-4" x-data="{ openImage: null }">
                                    @foreach($lapangan->images as $path)
                                        <div class="group relative aspect-square rounded-2xl overflow-hidden cursor-pointer border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-500"
                                             @click="openImage = '{{ \Illuminate\Support\Facades\Storage::url($path) }}'">
                                             <img src="{{ \Illuminate\Support\Facades\Storage::url($path) }}" 
                                                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 bg-slate-100"
                                                 loading="lazy" decoding="async">
                                            <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                                <i class="fas fa-search-plus text-white text-2xl"></i>
                                            </div>
                                        </div>
                                    @endforeach

                                    {{-- Simple Modal Lightbox --}}
                                    <template x-teleport="body">
                                        <div x-show="openImage" 
                                             class="fixed inset-0 z-[999] flex items-center justify-center p-4 bg-slate-900/90 backdrop-blur-sm"
                                             @click="openImage = null"
                                             x-transition:enter="transition ease-out duration-300"
                                             x-transition:enter-start="opacity-0"
                                             x-transition:enter-end="opacity-100"
                                             x-transition:leave="transition ease-in duration-200"
                                             x-transition:leave-start="opacity-100"
                                             x-transition:leave-end="opacity-0">
                                            <div class="relative max-w-5xl w-full max-h-[90vh] flex items-center justify-center">
                                                <img :src="openImage" class="max-w-full max-h-[85vh] object-contain rounded-2xl shadow-2xl">
                                                <button class="absolute -top-12 right-0 text-white text-3xl hover:scale-110 transition-transform">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            @else
                                <div class="text-center py-20 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200">
                                    <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm">
                                        <i class="fas fa-images text-slate-200 text-3xl"></i>
                                    </div>
                                    <p class="text-slate-400 font-bold">Belum ada foto galeri.</p>
                                    <p class="text-xs text-slate-300 mt-1 uppercase tracking-widest font-black">Owner belum mengunggah foto dokumentasi</p>
                                </div>
                            @endif
                        </div>

                        {{-- Location Tab --}}
                        <div x-show="activeTab === 'location'" 
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 translate-y-4"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="space-y-6">
                            <h3 class="text-xl font-black text-slate-900 mb-4 flex items-center gap-2">
                                <span class="w-1.5 h-6 bg-indigo-600 rounded-full"></span>
                                Lokasi Detail
                            </h3>
                            <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 space-y-4">
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-white shadow-sm flex items-center justify-center flex-shrink-0 border border-slate-200">
                                        <i class="fas fa-map-marked-alt text-indigo-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-slate-900 font-bold mb-1">Alamat Lengkap</p>
                                        <p class="text-slate-600 text-sm leading-relaxed">{{ $lapangan->alamat }}</p>
                                    </div>
                                </div>
                                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($lapangan->name . ' ' . $lapangan->alamat) }}" 
                                   target="_blank"
                                   class="inline-flex items-center gap-2 px-6 py-3 bg-white border border-slate-200 rounded-xl text-slate-700 font-bold text-sm hover:bg-indigo-50 hover:text-indigo-600 hover:border-indigo-200 transition-all shadow-sm">
                                    <i class="fab fa-google text-red-500"></i>
                                    Lihat di Google Maps
                                </a>
                            </div>
                        </div>

                        {{-- Reviews Tab --}}
                        <div x-show="activeTab === 'reviews'" 
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 translate-y-4"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="space-y-8">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-xl font-black text-slate-900 flex items-center gap-2">
                                    <span class="w-1.5 h-6 bg-indigo-600 rounded-full"></span>
                                    Ulasan Pengguna
                                </h3>
                                @if($lapangan->average_rating > 0)
                                    <div class="flex items-center gap-2 bg-amber-50 px-4 py-2 rounded-xl border border-amber-100">
                                        <i class="fas fa-star text-amber-400"></i>
                                        <span class="font-black text-amber-700">{{ number_format($lapangan->average_rating, 1) }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="space-y-6">
                                @forelse($lapangan->topLevelReviews()->latest()->get() as $review)
                                    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow duration-300">
                                        <div class="flex items-center justify-between mb-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center font-bold text-slate-500 text-sm uppercase">
                                                    {{ substr($review->user->name ?? 'U', 0, 1) }}
                                                </div>
                                                <div>
                                                    <p class="font-bold text-slate-900 text-sm leading-none mb-1">{{ $review->user->name ?? 'User' }}</p>
                                                    <p class="text-[10px] text-slate-400 font-medium uppercase tracking-wider">{{ $review->created_at->diffForHumans() }}</p>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-0.5">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star text-[10px] {{ $i <= $review->rating ? 'text-amber-400' : 'text-slate-200' }}"></i>
                                                @endfor
                                            </div>
                                        </div>
                                        <p class="text-slate-600 text-sm leading-relaxed italic">"{{ $review->comment }}"</p>
                                    </div>
                                @empty
                                    <div class="text-center py-12 bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200">
                                        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm">
                                            <i class="far fa-comment-dots text-slate-300 text-2xl"></i>
                                        </div>
                                        <p class="text-slate-400 font-medium">Belum ada ulasan untuk lapangan ini.</p>
                                        <p class="text-xs text-slate-300">Jadilah yang pertama memberikan ulasan!</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Booking Form Card --}}
                <div class="lg:sticky lg:top-8 self-start">
                    <div class="bg-white p-6 md:p-8 rounded-2xl shadow-2xl border border-gray-100/50">
                        <form action="{{ route('booking.store', $lapangan) }}" method="POST">
                            @csrf
                            <input type="hidden" name="lapangan_id" value="{{ $lapangan->id }}">

                            {{-- Owner Info --}}
                            @if ($lapangan->owner)
                                <div class="mb-4 flex items-center gap-3 bg-slate-50 p-3 rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                                    <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-white flex items-center justify-center border border-slate-200 shadow-sm">
                                        <span class="text-sm font-black text-indigo-600 uppercase">{{ substr($lapangan->owner->name, 0, 1) }}</span>
                                    </div>
                                    <div class="flex-grow min-w-0">
                                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none mb-1">Dikelola Oleh</p>
                                        <a href="{{ route('venue.owner.show', $lapangan->owner->id) }}" class="text-sm font-bold text-slate-900 hover:text-indigo-600 transition-colors flex items-center gap-1 group">
                                            <span class="truncate">{{ $lapangan->owner->name }}</span>
                                            <svg class="w-4 h-4 text-sky-500 flex-shrink-0 transition-transform group-hover:scale-110" fill="currentColor" viewBox="0 0 24 24"><path d="M23,12L20.56,9.22L20.9,5.54L17.29,4.72L15.4,1.54L12,3L8.6,1.54L6.71,4.72L3.1,5.53L3.44,9.21L1,12L3.44,14.78L3.1,18.47L6.71,19.29L8.6,22.47L12,21L15.4,22.46L17.29,19.28L20.9,18.46L20.56,14.78L23,12M10,17L6,13L7.41,11.59L10,14.17L16.59,7.58L18,9L10,17Z"/></svg>
                                        </a>
                                    </div>
                                </div>
                            @endif

                            {{-- Price --}}
                            <div class="mb-6">
                                <p class="text-4xl font-black text-indigo-600 leading-tight">
                                    Rp{{ number_format($lapangan->price_per_hour, 0, ',', '.') }}
                                    <span class="text-base font-medium text-gray-500 tracking-normal inline-block mt-1">/ jam</span>
                                </p>
                            </div>

                            {{-- Date Input --}}
                            <div>
                                <label for="tanggal_booking" class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Pilih Tanggal</label>
                                <input type="date" id="tanggal_booking" name="tanggal_booking" 
                                       value="{{ request('tanggal_booking', now()->format('Y-m-d')) }}" 
                                       min="{{ now()->format('Y-m-d') }}"
                                       onchange="this.form.submit()"
                                       class="w-full rounded-xl border-gray-200 focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 text-gray-700 py-3.5 px-4 mb-6 shadow-sm font-semibold text-lg">
                            </div>

                            {{-- Time Slots --}}
                            <div>
                                <div class="flex flex-wrap items-center text-[9px] text-slate-400 font-bold uppercase tracking-widest gap-x-3 gap-y-1 mb-3">
                                    <span class="flex items-center"><span class="w-2 h-2 bg-emerald-500 rounded-full mr-1"></span>Tersedia</span>
                                    <span class="flex items-center"><span class="w-2 h-2 bg-rose-500 rounded-full mr-1"></span>Terisi</span>
                                </div>
                                <div class="grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-3 gap-2.5 mb-8">
                                    @foreach($jadwals as $jadwal)
                                        <div class="relative">
                                            <input type="checkbox" id="jadwal_{{ $jadwal->id }}" name="jadwal_id[]" value="{{ $jadwal->id }}" class="hidden peer"
                                                   @if(!$jadwal->is_available) disabled @endif>
                                            
                                            @if($jadwal->is_available)
                                                <label for="jadwal_{{ $jadwal->id }}" class="flex flex-col items-center justify-center text-center p-3 aspect-square rounded-xl cursor-pointer transition-all duration-300 border bg-emerald-500 border-emerald-600 text-white hover:bg-emerald-600 shadow-sm peer-checked:bg-slate-900 peer-checked:border-slate-950 peer-checked:text-white peer-checked:shadow-xl peer-checked:shadow-indigo-200 peer-checked:scale-[1.02] group">
                                                    <span class="text-xs font-bold leading-tight group-peer-checked:text-white">{{ substr($jadwal->jam_mulai, 0, 5) }}</span>
                                                    <span class="text-[9px] font-black tracking-tighter mt-1 text-emerald-100 group-peer-checked:text-indigo-100 transition-colors">Rp{{ number_format($lapangan->price_per_hour, 0, ',', '.') }}</span>
                                                </label>
                                            @else
                                                <div class="flex flex-col items-center justify-center text-center p-3 aspect-square rounded-xl cursor-not-allowed bg-rose-500 text-white border border-rose-600 opacity-90" title="Sudah Dipesan">
                                                    <span class="text-xs font-bold leading-tight">{{ substr($jadwal->jam_mulai, 0, 5) }}</span>
                                                    <span class="text-[9px] font-black tracking-tighter mt-1 uppercase text-rose-100">Terisi</span>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            
                            {{-- Booking Button --}}
                            @auth
                                <button type="submit" 
                                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 px-4 rounded-xl shadow-lg hover:shadow-xl shadow-indigo-200 hover:-translate-y-0.5 transition-all duration-200 text-lg flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    Booking Sekarang
                                </button>
                            @else
                                <a href="{{ route('login') }}" 
                                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 px-4 rounded-xl shadow-lg hover:shadow-xl shadow-indigo-200 hover:-translate-y-0.5 transition-all duration-200 text-lg flex text-center items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" /></svg>
                                    Login untuk Booking
                                </a>
                            @endauth
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
