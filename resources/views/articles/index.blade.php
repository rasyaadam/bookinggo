<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Artikel & Berita Olahraga') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <section class="bg-white py-16 sm:py-24">
                        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                            <div class="text-center max-w-3xl mx-auto">
                                <h2 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                                    Artikel & Berita Olahraga
                                </h2>
                                <p class="mt-4 text-lg text-slate-600">
                                    Baca berbagai informasi menarik seputar dunia olahraga untuk menambah wawasanmu.
                                </p>
                            </div>
                            <div class="mt-16 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                                {{-- Artikel 1 --}}
                                <div class="flex flex-col bg-slate-50 rounded-xl overflow-hidden border border-slate-200 hover:shadow-lg transition-shadow">
                                    <div class="aspect-video">
                                        <img src="{{ asset('images/futsal.png') }}" alt="Artikel 1" class="w-full h-full object-cover">
                                    </div>
                                    <div class="p-6 flex-grow">
                                        <span class="text-xs font-semibold text-emerald-700">TIPS & TRIK</span>
                                        <h3 class="mt-2 text-lg font-semibold text-slate-900">5 Tips Memilih Sepatu Futsal</h3>
                                        <p class="mt-2 text-sm text-slate-600 line-clamp-2">Memilih sepatu futsal yang tepat dapat meningkatkan performa dan mencegah cedera...</p>
                                        <div class="mt-4 text-xs text-slate-500">Oleh: Tim lapango | 2 Jan 2026</div>
                                    </div>
                                </div>
                                {{-- Artikel 2 --}}
                                <div class="flex flex-col bg-slate-50 rounded-xl overflow-hidden border border-slate-200 hover:shadow-lg transition-shadow">
                                    <div class="aspect-video">
                                        <img src="{{ asset('images/badminton.png') }}" alt="Artikel 2" class="w-full h-full object-cover">
                                    </div>
                                    <div class="p-6 flex-grow">
                                        <span class="text-xs font-semibold text-emerald-700">KESEHATAN</span>
                                        <h3 class="mt-2 text-lg font-semibold text-slate-900">Manfaat Pemanasan Sebelum Main</h3>
                                        <p class="mt-2 text-sm text-slate-600 line-clamp-2">Pemanasan adalah kunci untuk mempersiapkan otot dan sendi Anda sebelum aktivitas fisik...</p>
                                        <div class="mt-4 text-xs text-slate-500">Oleh: Tim lapango | 1 Jan 2026</div>
                                    </div>
                                </div>
                                {{-- Artikel 3 --}}
                                <div class="flex flex-col bg-slate-50 rounded-xl overflow-hidden border border-slate-200 hover:shadow-lg transition-shadow">
                                    <div class="aspect-video">
                                        <img src="{{ asset('images/basket.png') }}" alt="Artikel 3" class="w-full h-full object-cover">
                                    </div>
                                    <div class="p-6 flex-grow">
                                        <span class="text-xs font-semibold text-emerald-700">BERITA</span>
                                        <h3 class="mt-2 text-lg font-semibold text-slate-900">Lapangan Basket Baru di Pusat Kota</h3>
                                        <p class="mt-2 text-sm text-slate-600 line-clamp-2">Sebuah fasilitas olahraga baru dengan standar internasional telah dibuka untuk umum...</p>
                                        <div class="mt-4 text-xs text-slate-500">Oleh: Tim lapango | 31 Des 2025</div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center mt-12">
                                <a href="#" class="text-emerald-600 hover:text-emerald-700 font-semibold">
                                    Lihat semua artikel &rarr;
                                </a>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
