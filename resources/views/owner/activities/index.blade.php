<x-owner-layout>
    <x-slot name="header">
        Log Aktivitas Seluruhnya
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="bg-white p-8 md:p-12 rounded-[3rem] shadow-2xl shadow-slate-200/50 border border-slate-100">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-12">
                <div>
                    <h2 class="text-3xl font-black text-slate-900 tracking-tight">Riwayat Aktivitas</h2>
                    <p class="text-sm font-medium text-slate-400 mt-2">Daftar lengkap transaksi dan interaksi sistem anda.</p>
                </div>
                <div class="px-6 py-3 bg-slate-900 text-white rounded-2xl text-xs font-black uppercase tracking-widest shadow-xl">
                    Total {{ $allActivities->total() }} Aktivitas
                </div>
            </div>

            <div class="space-y-10 relative">
                <!-- Vertical Timeline Line -->
                <div class="absolute left-8 top-0 bottom-0 w-1 bg-gradient-to-b from-indigo-100 via-sky-100 to-transparent rounded-full -z-0"></div>
                
                @forelse($allActivities as $activity)
                    <div class="relative flex items-start gap-8 z-10 group">
                        <!-- Timeline Icon with pulse effect on hover -->
                        <div class="flex-shrink-0 w-16 h-16 rounded-[1.5rem] bg-white border-2 border-slate-100 shadow-xl flex items-center justify-center transition-all duration-500 group-hover:scale-110 group-hover:rotate-6 group-hover:shadow-indigo-100
                            {{ $activity['color'] == 'indigo' ? 'text-indigo-600' : 'text-sky-600' }}">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                {!! $activity['icon'] !!}
                            </svg>
                        </div>

                        <!-- Content Body -->
                        <div class="flex-grow">
                            <div class="bg-slate-50/50 p-6 md:p-8 rounded-[2rem] border border-transparent group-hover:bg-white group-hover:border-slate-100 group-hover:shadow-2xl transition-all duration-500">
                                <div class="flex flex-col sm:flex-row justify-between items-start gap-3 mb-4">
                                    <h3 class="text-lg font-black text-slate-800 tracking-tight group-hover:text-indigo-600 transition-colors">{{ $activity['title'] }}</h3>
                                    <span class="inline-flex items-center px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-white text-slate-400 border border-slate-100 shadow-sm group-hover:border-indigo-100 group-hover:text-indigo-500 transition-all">
                                        {{ \Carbon\Carbon::parse($activity['time'])->translatedFormat('d M Y, H:i') }}
                                    </span>
                                </div>
                                <p class="text-sm font-medium text-slate-500 leading-relaxed">{{ $activity['desc'] }}</p>
                                
                                <div class="mt-6 flex items-center gap-2 text-[10px] font-black uppercase tracking-tighter text-slate-300">
                                    <span class="w-2 h-2 rounded-full {{ $activity['color'] == 'indigo' ? 'bg-indigo-400' : 'bg-sky-400' }}"></span>
                                    {{ $activity['type'] == 'booking' ? 'Sistem Booking' : 'Transaksi Pembayaran' }}
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-20 flex flex-col items-center">
                        <div class="w-24 h-24 rounded-full bg-slate-50 flex items-center justify-center mb-6">
                            <i class="fas fa-history text-slate-200 text-4xl"></i>
                        </div>
                        <p class="text-sm text-slate-400 font-black uppercase tracking-widest">Belum ada riwayat aktivitas ditemukan</p>
                        <a href="{{ route('owner.dashboard') }}" class="mt-6 text-indigo-600 font-bold hover:underline">Kembali ke Dashboard</a>
                    </div>
                @endforelse
            </div>
            
            @if($allActivities->hasPages())
                <div class="mt-12 flex justify-center">
                    {{ $allActivities->links() }}
                </div>
            @endif
        </div>
    </div>
</x-owner-layout>
