<x-owner-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Lapangan') }}
        </h2>
    </x-slot>

    <div class="p-6">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white shadow-md rounded-2xl">
                <div class="p-6">
                    <form action="{{ route('owner.lapangan.update', $lapangan) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        @include('owner.lapangan._form', ['lapangan' => $lapangan])

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('owner.lapangan.index') }}" class="inline-flex items-center px-4 py-2 bg-slate-200 border border-transparent rounded-md font-semibold text-xs text-slate-700 uppercase tracking-widest hover:bg-slate-300 focus:outline-none focus:ring ring-slate-300 disabled:opacity-25 transition ease-in-out duration-150 mr-2">
                                Batal
                            </a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-sky-500 to-cyan-400 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest shadow-lg hover:from-sky-600 hover:to-cyan-500 focus:outline-none focus:ring ring-sky-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Perbarui Lapangan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-owner-layout>
