<nav x-data="{ open: false }" class="bg-white shadow-sm sticky top-0 z-50 w-full">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex-shrink-0">
                <a href="{{ route('home') }}" class="text-2xl font-bold text-slate-800 hover:text-indigo-600 transition-colors">
                    Lapango
                </a>
            </div>

            <!-- Search Bar -->
            
            <!-- Desktop Menu -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <div class="flex space-x-1">
                    @guest
                        @php
                            $navLinks = [
                                'Beranda' => 'home',
                                'Lapangan' => 'lapangan.index',
                                'Tentang Kami' => 'lapango.info',
                            ];
                        @endphp
                        @foreach ($navLinks as $name => $route)
                            @php $isActive = Request::routeIs($route); @endphp
                            <a href="{{ route($route) }}"
                               class="px-3 py-2 rounded-md font-medium transition-colors {{ $isActive ? 'text-indigo-600 font-bold' : 'text-slate-900 hover:bg-indigo-50 hover:text-indigo-700' }}">
                                {{ $name }}
                            </a>
                        @endforeach
                    @else
                        @if (Auth::user()->role === 'pelanggan')
                            @php
                                $navLinks = [
                                    'Beranda' => 'home',
                                    'Lapangan' => 'lapangan.index',
                                    'Jadwal' => 'jadwal.index',
                                'Tentang Kami' => 'lapango.info',
                                ];
                            @endphp
                            @foreach ($navLinks as $name => $route)
                                @php $isActive = Request::routeIs($route); @endphp
                                <a href="{{ route($route) }}"
                                   class="px-3 py-2 rounded-md font-medium transition-colors {{ $isActive ? 'text-indigo-600 font-bold' : 'text-slate-900 hover:bg-indigo-50 hover:text-indigo-700' }}">
                                    {{ $name }}
                                </a>
                            @endforeach
                        @elseif(Auth::user()->role === 'owner')
                            <a href="{{ route('owner.dashboard') }}"
                               class="px-3 py-2 rounded-md font-medium transition-colors {{ Request::routeIs('owner.dashboard*') ? 'text-indigo-600 font-bold' : 'text-slate-900 hover:bg-indigo-50 hover:text-indigo-700' }}">
                                Dashboard
                            </a>
                        @elseif(Auth::user()->role === 'admin')
                             <a href="{{ route('admin.dashboard') }}"
                               class="px-3 py-2 rounded-md font-medium transition-colors {{ Request::routeIs('admin.dashboard*') ? 'text-indigo-600 font-bold' : 'text-slate-900 hover:bg-indigo-50 hover:text-indigo-700' }}">
                                Dashboard
                            </a>
                        @endif
                    @endguest
                </div>
            </div>

            <!-- Desktop Auth Links -->
            <div class="hidden sm:flex sm:items-center sm:ml-6 space-x-1">
                @auth
                    @if (Auth::user()->role === 'pelanggan')
                        {{-- Bagian Notifikasi --}}
                        <div class="relative ml-3" x-data="{ openNotifications: false }" @click.away="openNotifications = false">
                            <div>
                                <button @click="openNotifications = !openNotifications" class="relative flex items-center p-2 rounded-full text-slate-600 hover:text-indigo-700 hover:bg-indigo-50 focus:outline-none transition-colors">
                                    <i class="fas fa-bell text-lg"></i>
                                    @if ($notification_count > 0)
                                        <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">{{ $notification_count }}</span>
                                    @endif
                                </button>
                            </div>

                            <div x-show="openNotifications"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="transform opacity-100 scale-100"
                                 x-transition:leave-end="transform opacity-0 scale-95"
                                 class="absolute right-0 mt-2 w-72 rounded-md shadow-lg origin-top-right bg-white ring-1 ring-black ring-opacity-5 focus:outline-none"
                                 style="display: none;"
                                 @click="openNotifications = false">
                                <div class="px-4 py-2 text-sm text-gray-700 border-b border-gray-100 flex justify-between items-center">
                                    <h3 class="font-bold">Notifikasi</h3>
                                    @if ($notification_count > 0)
                                        <form method="POST" action="{{ route('notifications.markAllAsRead') }}">
                                            @csrf
                                            <button type="submit" class="text-xs text-indigo-600 hover:text-indigo-800 focus:outline-none">Tandai Semua Sudah Dibaca</button>
                                        </form>
                                    @endif
                                </div>
                                <div class="py-1 max-h-60 overflow-y-auto">
                                    @forelse ($notifications as $notification)
                                        {{-- Asumsi struktur notifikasi memiliki 'data' dengan 'message' dan 'url' --}}
                                        <a href="{{ $notification->data['url'] ?? '#' }}" class="block px-4 py-2 text-sm text-slate-900 hover:bg-slate-100 {{ $notification->read_at ? '' : 'font-semibold bg-indigo-50' }}">
                                            {{ $notification->data['message'] ?? 'Pemberitahuan baru' }}
                                            <span class="block text-xs text-gray-500">{{ $notification->created_at->diffForHumans() }}</span>
                                        </a>
                                    @empty
                                        <p class="px-4 py-2 text-sm text-gray-500">Tidak ada notifikasi baru.</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        {{-- Akhir Bagian Notifikasi --}}
                    @endif

                    <!-- Settings Dropdown -->
                    <div class="relative ml-3" x-data="{ open: false }" @click.away="open = false">
                        <div>
                            <button @click="open = !open" class="flex items-center text-sm font-medium text-slate-800 hover:text-indigo-700 transition-colors focus:outline-none">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ml-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </div>
                        <div x-show="open"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-48 rounded-md shadow-lg origin-top-right bg-white ring-1 ring-black ring-opacity-5 focus:outline-none"
                             style="display: none;"
                             @click="open = false">
                            <div class="py-1">
                                @if (Auth::user()->role === 'pelanggan')
                                    <a href="{{ route('booking.myBooking') }}" class="block w-full text-left px-4 py-2 text-sm transition-colors {{ Request::routeIs('booking.myBooking') ? 'text-indigo-600 bg-indigo-50 font-semibold' : 'text-slate-900 hover:bg-slate-100' }}">Booking Saya</a>
                                @endif
                                <a href="{{ Auth::user()->role === 'owner' ? route('owner.profile.edit') : route('profile.edit') }}" class="block w-full text-left px-4 py-2 text-sm transition-colors {{ Request::routeIs('profile.edit') || Request::routeIs('owner.profile.edit') ? 'text-indigo-600 bg-indigo-50 font-semibold' : 'text-slate-900 hover:bg-slate-100' }}">Profil</a>
                                <div class="border-t border-slate-100"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left block px-4 py-2 text-sm text-slate-900 hover:bg-slate-100">
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="relative ml-2" x-data="{ open: false }" @click.away="open = false">
                        <div>
                             <a href="{{ route('login') }}" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-slate-800 bg-indigo-50 hover:text-indigo-700 transition ease-in-out duration-150">
                                <div>Masuk</div>
                                
                             </a>
                        </div>
                                                
                    </div>
                    <a href="{{ route('register') }}"
                       class="ml-2 inline-flex items-center px-5 py-2.5 border border-transparent text-sm font-medium rounded-md shadow text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all">
                        Daftar
                    </a>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <div class="flex items-center sm:hidden">
                <button @click="open = !open" class="inline-flex items-center justify-center p-2 rounded-md text-slate-800 hover:text-slate-700 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500">
                    <span class="sr-only">Open main menu</span>
                    <svg x-show="!open" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="open" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" @click.away="open = false" class="sm:hidden bg-white" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">
        @auth
            <div class="px-2 pt-2 pb-3 space-y-1">
                @if(Auth::user()->role === 'pelanggan')
                    <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md text-base font-medium transition-colors {{ Request::routeIs('home') ? 'text-indigo-600 font-bold bg-indigo-50' : 'text-slate-900 hover:text-indigo-700 hover:bg-indigo-50' }}">Beranda</a>
                    <a href="{{ route('lapangan.index') }}" class="block px-3 py-2 rounded-md text-base font-medium transition-colors {{ Request::routeIs('lapangan.index') ? 'text-indigo-600 font-bold bg-indigo-50' : 'text-slate-900 hover:text-indigo-700 hover:bg-indigo-50' }}">Lapangan</a>
                    <a href="{{ route('jadwal.index') }}" class="block px-3 py-2 rounded-md text-base font-medium transition-colors {{ Request::routeIs('jadwal.index') ? 'text-indigo-600 font-bold bg-indigo-50' : 'text-slate-900 hover:text-indigo-700 hover:bg-indigo-50' }}">Jadwal</a>
                    <a href="{{ route('lapango.info') }}" class="block px-3 py-2 rounded-md text-base font-medium transition-colors {{ Request::routeIs('lapango.info') ? 'text-indigo-600 font-bold bg-indigo-50' : 'text-slate-900 hover:text-indigo-700 hover:bg-indigo-50' }}">Tentang Kami</a>
                @elseif(Auth::user()->role === 'owner')
                     <a href="{{ route('owner.dashboard') }}" class="block px-3 py-2 rounded-md text-base font-medium transition-colors {{ Request::routeIs('owner.dashboard*') ? 'text-indigo-600 font-bold bg-indigo-50' : 'text-slate-900 hover:text-indigo-700 hover:bg-indigo-50' }}">Dashboard</a>
                @elseif(Auth::user()->role === 'admin')
                     <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-md text-base font-medium transition-colors {{ Request::routeIs('admin.dashboard*') ? 'text-indigo-600 font-bold bg-indigo-50' : 'text-slate-900 hover:text-indigo-700 hover:bg-indigo-50' }}">Dashboard</a>
                @endif
            </div>
            <div class="pt-4 pb-3 border-t border-slate-200">
                <div class="px-2 space-y-1">
                     @if (Auth::user()->role === 'pelanggan')
                        <a href="{{ route('booking.myBooking') }}" class="block px-3 py-2 rounded-md text-base font-medium transition-colors {{ Request::routeIs('booking.myBooking') ? 'text-indigo-600 font-bold bg-indigo-50' : 'text-slate-900 hover:text-indigo-700 hover:bg-indigo-50' }}">Booking Saya</a>
                        <a href="{{ route('notifications.index') }}" class="block px-3 py-2 rounded-md text-base font-medium transition-colors {{ Request::routeIs('notifications.index') ? 'text-indigo-600 font-bold bg-indigo-50' : 'text-slate-900 hover:text-indigo-700 hover:bg-indigo-50' }}">
                            Notifikasi
                            @if ($notification_count > 0)
                                <span class="ml-2 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 bg-red-600 rounded-full">{{ $notification_count }}</span>
                            @endif
                        </a>
                    @endif
                    <a href="{{ Auth::user()->role === 'owner' ? route('owner.profile.edit') : route('profile.edit') }}" class="block px-3 py-2 rounded-md text-base font-medium transition-colors {{ Request::routeIs('profile.edit') || Request::routeIs('owner.profile.edit') ? 'text-indigo-600 bg-indigo-50 font-semibold' : 'text-slate-900 hover:bg-slate-100' }}">Profil</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left block px-3 py-2 rounded-md text-base font-medium text-slate-900 hover:text-red-700 hover:bg-red-50">Keluar</button>
                    </form>
                </div>
            </div>
        @else
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md text-base font-medium transition-colors {{ Request::routeIs('home') ? 'text-indigo-600 font-bold bg-indigo-50' : 'text-slate-900 hover:text-indigo-700 hover:bg-indigo-50' }}">Beranda</a>
                <a href="{{ route('lapangan.index') }}" class="block px-3 py-2 rounded-md text-base font-medium transition-colors {{ Request::routeIs('lapangan.index') ? 'text-indigo-600 font-bold bg-indigo-50' : 'text-slate-900 hover:text-indigo-700 hover:bg-indigo-50' }}">Lapangan</a>
                <a href="{{ route('lapango.info') }}" class="block px-3 py-2 rounded-md text-base font-medium transition-colors {{ Request::routeIs('lapango.info') ? 'text-indigo-600 font-bold bg-indigo-50' : 'text-slate-900 hover:text-indigo-700 hover:bg-indigo-50' }}">Tentang Kami</a>
             </div>
             <div class="pt-4 pb-3 border-t border-slate-200">
                <a href="{{ route('login') }}" class="block px-3 py-2 rounded-md text-base font-medium transition-colors {{ Request::routeIs('login') ? 'text-indigo-600 font-bold bg-indigo-50' : 'text-slate-900 hover:text-indigo-700 hover:bg-indigo-50' }}">Masuk Pelanggan</a>
                <a href="{{ route('owner.login') }}" class="block px-3 py-2 rounded-md text-base font-medium transition-colors {{ Request::routeIs('owner.login') ? 'text-indigo-600 font-bold bg-indigo-50' : 'text-slate-900 hover:text-indigo-700 hover:bg-indigo-50' }}">Masuk Owner</a>
                <a href="{{ route('register') }}" class="block w-full text-center mt-2 px-3 py-2 rounded-md text-base font-medium bg-indigo-600 text-white hover:bg-indigo-700 shadow">Daftar</a>
            </div>
        @endguest
    </div>
</nav>
