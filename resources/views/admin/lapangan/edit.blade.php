@extends('layouts.admin') {{-- Ganti dengan layout admin utama Anda --}}

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-lg">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Lapangan: {{ $lapangan->name }}</h2>

        <form action="{{ route('admin.lapangan.update', $lapangan) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Nama Lapangan -->
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">Nama Lapangan</label>
                <input type="text" name="name" id="name" value="{{ old('name', $lapangan->name) }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Harga per Jam -->
            <div class="mb-4">
                <label for="price_per_hour" class="block text-sm font-medium text-gray-700">Harga per Jam</label>
                <div class="mt-1 relative rounded-md shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="text-gray-500 sm:text-sm">Rp</span>
                    </div>
                    <input type="number" name="price_per_hour" id="price_per_hour" value="{{ old('price_per_hour', $lapangan->price_per_hour) }}" class="block w-full pl-8 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                </div>
                 @error('price_per_hour')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div class="mb-6">
                <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                <select id="status" name="status" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option value="pending" {{ old('status', $lapangan->status) == 'pending' ? 'selected' : '' }}>Menunggu</option>
                    <option value="approved" {{ old('status', $lapangan->status) == 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="rejected" {{ old('status', $lapangan->status) == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    <option value="inactive" {{ old('status', $lapangan->status) == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
                @error('status')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.lapangan.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 text-sm font-medium rounded-md hover:bg-gray-300">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
