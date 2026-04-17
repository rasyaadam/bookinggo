<x-owner-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Jadwal Lapangan Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form action="{{ route('owner.jadwal.store') }}" method="POST">
                        @csrf

                        <div class="space-y-6">
                            <!-- Lapangan and Hari -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="lapangan_id" class="block text-sm font-medium text-gray-700">Lapangan</label>
                                    <select name="lapangan_id" id="lapangan_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                        <option value="">Pilih Lapangan</option>
                                        @foreach ($lapangans as $lapangan)
                                            <option value="{{ $lapangan->id }}" {{ old('lapangan_id') == $lapangan->id ? 'selected' : '' }}>
                                                {{ $lapangan->name }} ({{ $lapangan->type }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('lapangan_id')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="tanggal" class="block text-sm font-medium text-gray-700">Tanggal</label>
                                    <input type="text" name="tanggal[]" id="tanggal" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" multiple="multiple">
                                    @error('tanggal')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                    @error('tanggal.*')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Jam Mulai, Jam Selesai, Harga -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label for="jam_mulai" class="block text-sm font-medium text-gray-700">Jam Mulai</label>
                                    <input type="time" name="jam_mulai" id="jam_mulai" value="{{ old('jam_mulai') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    @error('jam_mulai')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="jam_selesai" class="block text-sm font-medium text-gray-700">Jam Selesai</label>
                                    <input type="time" name="jam_selesai" id="jam_selesai" value="{{ old('jam_selesai') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    @error('jam_selesai')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="harga" class="block text-sm font-medium text-gray-700">Harga</label>
                                    <input type="number" name="harga" id="harga" value="{{ old('harga') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" min="0">
                                    @error('harga')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Status -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Status</label>
                                <div class="mt-1 flex items-center space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="status" value="aktif" class="form-radio h-4 w-4 text-indigo-600 focus:ring-indigo-500" {{ old('status', 'aktif') == 'aktif' ? 'checked' : '' }}>
                                        <span class="ml-2 text-gray-700">Aktif</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="status" value="nonaktif" class="form-radio h-4 w-4 text-indigo-600 focus:ring-indigo-500" {{ old('status') == 'nonaktif' ? 'checked' : '' }}>
                                        <span class="ml-2 text-gray-700">Nonaktif</span>
                                    </label>
                                </div>
                                @error('status')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>


                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                // Initialize Flatpickr for the 'tanggal' input
                               flatpickr("#tanggal", {
                               mode: "multiple",
                               dateFormat: "d-m-Y",
                               altInput: true,
                               altFormat: "d-m-Y", 
                                  

                                                                @php
                                                                    $oldTanggal = old('tanggal', []);
                                                                    $formattedOldTanggal = collect($oldTanggal)->map(function($date) {
                                                                        return \Carbon\Carbon::parse($date)->format('d-m-Y');
                                                                    })->toArray();
                                                                @endphp
                                                                // Set default date if oldTanggal exists
                                                                // old('tanggal') returns an array of YYYY-MM-DD strings for multiple dates
                                                                defaultDate: @json($formattedOldTanggal),                                });
                            });
                        </script>
                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('owner.jadwal.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest hover:bg-gray-300 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150 mr-2">
                                Batal
                            </a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Simpan Jadwal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
