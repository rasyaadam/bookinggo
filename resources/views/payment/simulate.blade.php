<x-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
        <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
            <div class="mb-4 text-center">
                <h1 class="text-2xl font-bold text-gray-800">Simulasi Pembayaran</h1>
                <p class="text-sm text-gray-500">Ini adalah halaman simulasi. Tidak ada transaksi uang sungguhan yang terjadi.</p>
            </div>

            <div class="p-6 bg-gray-50 border border-gray-200 rounded-md mb-6">
                <h2 class="text-xl font-semibold mb-3">Metode: {{ $paymentMethod->name }}</h2>
                <p class="text-gray-700 mb-2">Booking ID: #{{ $booking->id }}</p>
                <p class="text-gray-700 mb-2">Pembayar: {{ $booking->user->name }}</p>
                <p class="text-gray-700 mb-2">Lapangan: {{ $booking->lapangan->name }}</p>
                <p class="text-gray-700 mb-2">Total Harga Booking: Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</p>

                @if ($paymentMethod->account_name)
                    <p class="text-gray-700">Atas Nama: <span class="font-medium">{{ $paymentMethod->account_name }}</span></p>
                @endif
                @if ($paymentMethod->account_number)
                    <p class="text-gray-700">Nomor Akun: <span class="font-medium">{{ $paymentMethod->account_number }}</span></p>
                @endif
                @if ($paymentMethod->instructions)
                    <p class="text-gray-700 mt-2">Instruksi: <span class="font-medium">{{ $paymentMethod->instructions }}</span></p>
                @endif
            </div>

            {{-- Formulir Simulasi Transaksi --}}
            <form action="{{ route('pembayaran.create', $booking) }}" method="GET">
                <input type="hidden" name="simulated_payment_success" value="1">
                {{-- Menggunakan session untuk transfer payment_type, jadi tidak perlu di sini --}}
                <div class="flex items-center justify-end mt-4">
                    <button type="submit" class="w-full px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                        Simulasikan Transaksi Berhasil
                    </button>
                </div>
            </form>

            <div class="mt-4 text-center text-sm text-gray-500">
                Tekan tombol di atas untuk kembali ke halaman pembayaran dan melanjutkan unggah bukti.
            </div>
        </div>
    </div>
</x-guest-layout>
