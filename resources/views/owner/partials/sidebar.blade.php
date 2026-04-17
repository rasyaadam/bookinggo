<div class="z-20 flex flex-col w-64 h-screen px-4 py-8 text-white bg-gray-800 border-r">
    <a href="{{ route('owner.dashboard') }}" class="flex items-center text-2xl font-bold">
         <svg class="w-8 h-8 mr-2 text-indigo-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.5-7C11.5 5 13 7.5 13 10c2-.5 2.5 2.5 2.5 2.5-.5-2-2-2-2-2-2 2-2.5 4.5-2.5 4.5-.5 2.5.5 4.5 2.657 2.157z" />
        </svg>
        <span>lapango</span>
    </a>
    <div class="relative mt-6">
        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
            <svg class="w-5 h-5 text-gray-400" viewBox="0 0 24 24" fill="none">
                <path d="M21 21L15 15M17 10C17 13.866 13.866 17 10 17C6.13401 17 3 13.866 3 10C3 6.13401 6.13401 3 10 3C13.866 3 17 6.13401 17 10Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </span>

        <input type="text" class="w-full py-2 pl-10 pr-4 text-white bg-gray-700 border-transparent rounded-md focus:border-indigo-400 focus:ring focus:ring-opacity-40 focus:ring-indigo-300" placeholder="Search">
    </div>

    <nav class="mt-10">
        <a class="flex items-center px-4 py-2 mt-5 text-gray-300 transition-colors duration-200 transform rounded-md hover:bg-gray-700 hover:text-white {{ request()->routeIs('owner.dashboard') ? 'bg-gray-700' : '' }}" href="{{ route('owner.dashboard') }}">
            <i class="w-5 h-5 fas fa-tachometer-alt"></i>
            <span class="mx-4 font-medium">Dashboard</span>
        </a>

        <a class="flex items-center px-4 py-2 mt-5 text-gray-300 transition-colors duration-200 transform rounded-md hover:bg-gray-700 hover:text-white {{ request()->routeIs('owner.lapangan.*') ? 'bg-gray-700' : '' }}" href="{{ route('owner.lapangan.index') }}">
            <i class="w-5 h-5 fas fa-futbol"></i>
            <span class="mx-4 font-medium">Lapangan Saya</span>
        </a>
        


        {{-- Jadwal Routes for Owner --}}
        <a class="flex items-center px-4 py-2 mt-5 text-gray-300 transition-colors duration-200 transform rounded-md hover:bg-gray-700 hover:text-white {{ request()->routeIs('owner.jadwal.*') ? 'bg-gray-700' : '' }}" href="{{ route('owner.jadwal.index') }}">
            <i class="w-5 h-5 fas fa-calendar-alt"></i>
            <span class="mx-4 font-medium">Jadwal & Jam</span>
        </a>
        <a class="flex items-center px-4 py-2 mt-5 text-gray-300 transition-colors duration-200 transform rounded-md hover:bg-gray-700 hover:text-white {{ request()->routeIs('owner.reviews.*') ? 'bg-gray-700' : '' }}" href="{{ route('owner.reviews.index') }}">
            <i class="w-5 h-5 fas fa-star"></i>
            <span class="mx-4 font-medium">Ulasan Pelanggan</span>
        </a>

        {{-- Other links that might exist --}}
        {{-- <a class="flex items-center px-4 py-2 mt-5 text-gray-300 transition-colors duration-200 transform rounded-md hover:bg-gray-700 hover:text-white {{ request()->routeIs('owner.laporan.*') ? 'bg-gray-700' : '' }}" href="{{ route('owner.laporan.index') }}">
            <i class="w-5 h-5 fas fa-file-alt"></i>
            <span class="mx-4 font-medium">Laporan</span>
        </a> --}}
        {{-- <a class="flex items-center px-4 py-2 mt-5 text-gray-300 transition-colors duration-200 transform rounded-md hover:bg-gray-700 hover:text-white {{ request()->routeIs('owner.profile.*') ? 'bg-gray-700' : '' }}" href="{{ route('owner.profile.edit') }}">
            <i class="w-5 h-5 fas fa-user-cog"></i>
            <span class="mx-4 font-medium">Profil Saya</span>
        </a> --}}

    </nav>
</div>
