@extends('layouts.app') {{-- Sesuaikan dengan layout utama aplikasi Anda --}}

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Pembayaran Booking #{{ $booking->id }}</h1>

    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Error!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        <p class="text-gray-700 text-base mb-2">Lapangan: {{ $booking->lapangan->name }}</p>
        <p class="text-gray-700 text-base mb-2">Tanggal: {{ \Carbon\Carbon::parse($booking->booking_date)->format('d F Y') }}</p>
        <p class="text-gray-700 text-base mb-2">Jam: {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}</p>
        <p class="text-gray-700 text-base mb-4 font-bold">Total Harga: Rp. {{ number_format($booking->total_price, 0, ',', '.') }}</p>

        <button id="pay-button" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
            Bayar Sekarang
        </button>

        <form id="check-status-form" action="{{ route('midtrans.checkStatus', $booking->id) }}" method="POST" class="inline-block ml-4">
            @csrf
            <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Cek Status Pembayaran
            </button>
        </form>

        <div id="result-json" class="mt-4 p-4 bg-gray-100 rounded hidden">
            <h3 class="font-bold">Hasil Cek Status:</h3>
            <pre class="whitespace-pre-wrap text-sm" id="json-output"></pre>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
    // Untuk sandbox, gunakan URL ini. Untuk produksi, ganti dengan "https://app.midtrans.com/snap/snap.js"
    const snapScriptUrl = "{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}";
    const clientKey = "{{ config('services.midtrans.client_key') }}";

    // Muat skrip Snap.js secara dinamis
    const script = document.createElement('script');
    script.src = snapScriptUrl;
    script.setAttribute('data-client-key', clientKey);
    document.body.appendChild(script);

    document.getElementById('pay-button').onclick = function () {
        snap.pay('{{ $snapToken }}', {
            onSuccess: function(result){
                /* You may add your own implementation here */
                alert("Pembayaran berhasil!");
                console.log(result);
                // Otomatis cek status setelah sukses
                document.getElementById('check-status-form').submit();
            },
            onPending: function(result){
                /* You may add your own implementation here */
                alert("Pembayaran Anda dalam proses.");
                console.log(result);
            },
            onError: function(result){
                /* You may add your own implementation here */
                alert("Pembayaran gagal!");
                console.log(result);
            },
            onClose: function(){
                /* You may add your own implementation here */
                alert('Anda menutup popup tanpa menyelesaikan pembayaran');
            }
        });
    };

    document.getElementById('check-status-form').addEventListener('submit', function(event) {
        event.preventDefault(); // Mencegah form submit secara default
        const form = event.target;
        const jsonOutput = document.getElementById('json-output');
        const resultJsonDiv = document.getElementById('result-json');

        fetch(form.action, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') // Ambil CSRF token
            },
            body: JSON.stringify({}) // Kirim body kosong atau data relevan jika diperlukan
        })
        .then(response => response.json())
        .then(data => {
            jsonOutput.textContent = JSON.stringify(data, null, 2);
            resultJsonDiv.classList.remove('hidden'); // Tampilkan div hasil
            alert('Status pembayaran berhasil diperiksa: ' + data.message);
            if (data.booking_status === 'paid') {
                // Opsional: Redirect atau update UI setelah pembayaran berhasil
                window.location.href = "{{ route('booking.show', $booking->id) }}"; // Ganti dengan rute detail booking Anda
            }
        })
        .catch(error => {
            console.error('Error:', error);
            jsonOutput.textContent = 'Error checking payment status: ' + error.message;
            resultJsonDiv.classList.remove('hidden');
            alert('Terjadi kesalahan saat memeriksa status pembayaran.');
        });
    });
</script>
@endpush
