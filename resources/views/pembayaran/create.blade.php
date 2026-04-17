<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pembayaran Down Payment Booking') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-6">Pembayaran Booking Lapangan #{{ $booking->id }}</h3>

                    @if (session('error'))
                        <div class="mb-4 p-4 bg-red-100 text-red-700 border border-red-300 rounded-md">
                            {{ session('error') }}
                        </div>
                    @endif
                    @if (session('info'))
                        <div class="mb-4 p-4 bg-blue-100 text-blue-700 border border-blue-300 rounded-md">
                            {{ session('info') }}
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-100 text-red-700 border border-red-300 rounded-md">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Informasi Booking --}}
                    <div class="mb-6 p-4 border rounded-md bg-gray-50">
                        <p class="text-sm text-gray-600">Booking untuk lapangan: <span class="font-medium">{{ $booking->lapangan->name }}</span></p>
                        <p class="text-sm text-gray-600">Tanggal: <span class="font-medium">{{ \Carbon\Carbon::parse($booking->tanggal_booking)->isoFormat('dddd, D MMMM Y') }}</span></p>
                        <p class="text-sm text-gray-600">Waktu: <span class="font-medium">{{ \Carbon\Carbon::parse($booking->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->jam_selesai)->format('H:i') }}</span></p>
                        <p class="text-sm text-gray-600">Total harga booking: <span class="font-medium">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</span></p>
                    </div>

                    {{-- Pilihan Pembayaran DP / Pelunasan --}}
                    <div class="mb-6 p-4 border rounded-md bg-indigo-50 border-indigo-200">
                        <h4 class="text-xl font-bold mb-4 text-indigo-800">Pilih Tipe Pembayaran Anda</h4>
                        <div class="flex items-center space-x-4">
                            {{-- Opsi Bayar DP --}}
                            @if ($booking->status === 'pending_payment')
                                <label for="pay_dp" class="flex items-center cursor-pointer">
                                    <input type="radio" id="pay_dp" name="payment_type_selection" value="dp"
                                           class="form-radio h-4 w-4 text-indigo-600 transition duration-150 ease-in-out" checked>
                                    <span class="ml-2 text-base text-gray-700 font-medium">Bayar Down Payment (DP) - Rp {{ number_format($amountToPayForDp, 0, ',', '.') }}</span>
                                </label>
                            @endif

                            {{-- Opsi Bayar Lunas (jika belum lunas) --}}
                            @if ($booking->status !== 'paid' && $amountToPayForFull > 0)
                                <label for="pay_full" class="flex items-center cursor-pointer">
                                    <input type="radio" id="pay_full" name="payment_type_selection" value="full"
                                           class="form-radio h-4 w-4 text-indigo-600 transition duration-150 ease-in-out"
                                           @if($booking->status === 'dp_paid' || $booking->status === 'pending_payment') @else checked @endif>
                                    <span class="ml-2 text-base text-gray-700 font-medium">Bayar Lunas - Rp {{ number_format($amountToPayForFull, 0, ',', '.') }}</span>
                                </label>
                            @endif
                        </div>
                        @if ($booking->status === 'pending_payment')
                            <p class="mt-4 text-sm text-gray-700">Pilih DP untuk mengamankan booking Anda, atau Lunas untuk pembayaran penuh.</p>
                        @elseif ($booking->status === 'dp_paid')
                            <p class="mt-4 text-sm text-gray-700">Anda telah membayar DP sebesar Rp {{ number_format($booking->dp_paid_amount, 0, ',', '.') }}. Silakan lakukan pelunasan.</p>
                        @endif
                        <input type="hidden" name="payment_type" id="hidden_payment_type" value="{{ $booking->status === 'pending_payment' ? 'dp' : 'full' }}">
                    </div>

                    <p class="mb-4 text-gray-700">Silakan pilih metode pembayaran di bawah ini:</p>
                    <div class="mb-8 p-6 bg-gray-100 rounded-lg shadow-inner">
                        <p class="font-bold text-gray-800 text-lg mb-4">Pilih Metode Pembayaran:</p>
                        <div class="space-y-4">
                            @foreach ($allActivePaymentMethods as $method)
                                <label for="payment_method_{{ $method->id }}" class="flex items-center p-4 border rounded-md cursor-pointer hover:bg-gray-200 transition-colors duration-200">
                                    <input type="radio" id="payment_method_{{ $method->id }}" name="payment_method_id" value="{{ $method->id }}"
                                           class="form-radio h-4 w-4 text-indigo-600 transition duration-150 ease-in-out"
                                           data-name="{{ $method->name }}"
                                           data-account_name="{{ $method->account_name }}"
                                           data-account_number="{{ $method->account_number }}"
                                           data-instructions="{{ $method->instructions ? htmlspecialchars($method->instructions) : '' }}">
                                    <span class="ml-3 text-base font-medium text-gray-700">{{ $method->name }}</span>
                                </label>
                            @endforeach
                        </div>

                        @error('payment_method_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <button type="button" id="lanjutkan_pembayaran_btn" class="mt-4 px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 hidden">
                            Lanjutkan Pembayaran
                        </button>
                    </div>

                    {{-- Kontainer Dinamis untuk Detail Metode Pembayaran dan Form Unggah Bukti --}}
                    <div id="payment_details_and_form_container" class="hidden">
                        {{-- Detail Metode Pembayaran yang Dipilih --}}
                        <div id="selected_payment_method_details" class="mb-8 p-6 bg-white rounded-lg shadow-md border border-gray-200">
                            <p class="font-bold text-gray-800 text-lg mb-2">Detail Pembayaran Terpilih:</p>
                            <ul class="list-none space-y-2 text-gray-700">
                                <li id="detail_name"></li>
                                <li id="detail_account_name"></li>
                                <li id="detail_account_number"></li>
                                <li id="detail_instructions"></li>
                            </ul>
                        </div>

                        {{-- Form Upload Bukti Pembayaran --}}
                        <form action="{{ route('pembayaran.store', $booking) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                            @csrf
                            {{-- Hidden input for payment_method_id (will be updated by JS) --}}
                            <input type="hidden" name="payment_method_id" id="hidden_payment_method_id">
                            {{-- Hidden input for payment_type (will be updated by JS) --}}
                            <input type="hidden" name="payment_type" id="hidden_payment_type_form_submit">
                            
                            <div>
                                <label for="jumlah_bayar" class="block text-sm font-medium text-gray-700">Jumlah Pembayaran Anda</label>
                                <input type="number" id="jumlah_bayar" name="jumlah_bayar" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50" value="" required min="1">
                                @error('jumlah_bayar')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="bukti_pembayaran" class="block text-sm font-medium text-gray-700">Unggah Bukti Pembayaran</label>
                                <input type="file" id="bukti_pembayaran" name="bukti_pembayaran" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" required>
                                <p class="mt-2 text-xs text-gray-500">Format: JPG, JPEG, PNG. Max 2MB.</p>
                                @error('bukti_pembayaran')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Kirim Bukti Pembayaran
                            </button>
                        </form>

                        <p class="mt-6 text-sm text-gray-600">Setelah bukti pembayaran dikirim, kami akan melakukan verifikasi. Proses ini mungkin membutuhkan waktu.</p>
                    </div>

                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <!-- Midtrans Snap.js -->
    <script type="text/javascript" src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ $midtransClientKey }}"></script>
    <script>
        // --- Variabel Global dari Blade ---
        const midtransClientKey = "{{ $midtransClientKey }}";
        // ID metode pembayaran Midtrans yang dikirim dari backend. Bisa null jika tidak ditemukan.
        const midtransPaymentMethodId = {{ Js::from($midtransPaymentMethod->id ?? null) }};
        // Kode metode pembayaran Midtrans yang dikirim dari backend. Berguna sebagai fallback jika ID bermasalah.
        const midtransPaymentMethodCode = "{{ $midtransPaymentMethod->code ?? '' }}";
        const bookingId = {{ $booking->id }}; // ID booking yang sedang diproses

        document.addEventListener('DOMContentLoaded', function() {
            // ----- Elemen DOM -----
            const paymentTypeRadios = document.querySelectorAll('input[name="payment_type_selection"]');
            const paymentMethodRadios = document.querySelectorAll('input[name="payment_method_id"]');
            
            const hiddenPaymentType = document.getElementById('hidden_payment_type'); // untuk input hidden di form type selection
            const hiddenPaymentTypeFormSubmit = document.getElementById('hidden_payment_type_form_submit'); // untuk input hidden di form submit
            const hiddenPaymentMethodId = document.getElementById('hidden_payment_method_id');
            const jumlahBayarInput = document.getElementById('jumlah_bayar');

            const lanjutkanPembayaranBtn = document.getElementById('lanjutkan_pembayaran_btn');
            const paymentDetailsAndFormContainer = document.getElementById('payment_details_and_form_container');
            const selectedPaymentMethodDetails = document.getElementById('selected_payment_method_details');

            const detailName = document.getElementById('detail_name');
            const detailAccountName = document.getElementById('detail_account_name');
            const detailAccountNumber = document.getElementById('detail_account_number');
            const detailInstructions = document.getElementById('detail_instructions');

            // --- Data dari Blade ---
            const totalHarga = {{ $totalHarga }};
            const dpAmount = {{ $dpAmount }};
            const amountToPayForDp = {{ $amountToPayForDp }};
            const amountToPayForFull = {{ $amountToPayForFull }};

            // ----- Fungsi -----

            // Fungsi untuk memperbarui jumlah pembayaran (DP atau Lunas) berdasarkan pilihan tipe pembayaran
            function updatePaymentAmounts() {
                let selectedPaymentType = document.querySelector('input[name="payment_type_selection"]:checked');
                let amount = 0;

                // Logika untuk menentukan pilihan default jika belum ada yang terpilih
                if (!selectedPaymentType) {
                    if ({{ Js::from($booking->status === 'dp_paid') }} && document.getElementById('pay_full')) {
                        document.getElementById('pay_full').checked = true;
                        selectedPaymentType = document.getElementById('pay_full');
                    } else if ({{ Js::from($booking->status === 'pending_payment') }} && document.getElementById('pay_dp')) {
                        document.getElementById('pay_dp').checked = true;
                        selectedPaymentType = document.getElementById('pay_dp');
                    } else if (document.getElementById('pay_full')) {
                        document.getElementById('pay_full').checked = true;
                        selectedPaymentType = document.getElementById('pay_full');
                    } else if (document.getElementById('pay_dp')) {
                        document.getElementById('pay_dp').checked = true;
                        selectedPaymentType = document.getElementById('pay_dp');
                    }
                }
                
                if (selectedPaymentType) {
                    hiddenPaymentType.value = selectedPaymentType.value;
                    hiddenPaymentTypeFormSubmit.value = selectedPaymentType.value;
                    if (selectedPaymentType.value === 'dp') {
                        amount = amountToPayForDp; // Gunakan jumlah DP
                    } else if (selectedPaymentType.value === 'full') {
                        amount = amountToPayForFull; // Gunakan jumlah pelunasan
                    }
                }
                
                jumlahBayarInput.value = amount;
                jumlahBayarInput.min = amount > 0 ? amount : 1; // Pastikan minimal 1 jika ada jumlah
            }

            // Fungsi untuk memperbarui visibilitas tombol "Lanjutkan Pembayaran" berdasarkan pilihan metode pembayaran
            function updatePaymentDetailsSelection() {
                let selectedMethod = document.querySelector('input[name="payment_method_id"]:checked');
                
                if (selectedMethod) {
                    // Jika ada metode yang dipilih, tampilkan tombol "Lanjutkan Pembayaran"
                    lanjutkanPembayaranBtn.classList.remove('hidden');
                } else {
                    // Jika tidak ada metode yang dipilih, sembunyikan tombol
                    lanjutkanPembayaranBtn.classList.add('hidden');
                    paymentDetailsAndFormContainer.classList.add('hidden'); // Sembunyikan kontainer detail & form jika tidak ada metode dipilih
                }
            }

            // Fungsi untuk menampilkan detail metode pembayaran yang dipilih (untuk pembayaran offline)
            function displaySelectedMethodDetails(selectedMethod) {
                if (selectedMethod) {
                    detailName.innerHTML = `Metode: <span class="font-semibold">${selectedMethod.dataset.name}</span>`;
                    
                    // Tampilkan detail akun jika ada (bukan 'null' atau kosong)
                    if (selectedMethod.dataset.account_name && selectedMethod.dataset.account_name !== 'null') {
                        detailAccountName.innerHTML = `Atas Nama: <span class="font-semibold">${selectedMethod.dataset.account_name}</span>`;
                    } else {
                        detailAccountName.innerHTML = ''; // Kosongkan jika tidak ada
                    }

                    if (selectedMethod.dataset.account_number && selectedMethod.dataset.account_number !== 'null') {
                        detailAccountNumber.innerHTML = `Nomor Akun: <span class="font-semibold">${selectedMethod.dataset.account_number}</span>`;
                    } else {
                        detailAccountNumber.innerHTML = ''; // Kosongkan jika tidak ada
                    }
                    
                    // Tampilkan instruksi pembayaran jika ada
                    if (selectedMethod.dataset.instructions) {
                        detailInstructions.innerHTML = `Instruksi: <span class="font-medium">${selectedMethod.dataset.instructions}</span>`;
                    } else {
                        detailInstructions.innerHTML = ''; // Kosongkan jika tidak ada
                    }

                    hiddenPaymentMethodId.value = selectedMethod.value; // Simpan ID metode pembayaran terpilih
                    selectedPaymentMethodDetails.classList.remove('hidden'); // Tampilkan area detail
                } else {
                    selectedPaymentMethodDetails.classList.add('hidden'); // Sembunyikan area detail jika tidak ada metode terpilih
                    hiddenPaymentMethodId.value = ''; // Kosongkan ID jika tidak ada metode terpilih
                }
            }

            // ----- Event Listeners -----

            // Event listener untuk perubahan pilihan tipe pembayaran (DP/Full)
            paymentTypeRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    updatePaymentAmounts(); // Perbarui jumlah pembayaran yang ditampilkan
                    // Reset pilihan metode pembayaran dan sembunyikan form jika tipe pembayaran berubah
                    paymentDetailsAndFormContainer.classList.add('hidden');
                    lanjutkanPembayaranBtn.classList.add('hidden');
                    paymentMethodRadios.forEach(pmRadio => pmRadio.checked = false); // Reset pilihan metode pembayaran
                });
            });

            // Event listener untuk perubahan pilihan metode pembayaran
            paymentMethodRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    updatePaymentDetailsSelection(); // Atur visibilitas tombol 'Lanjutkan'
                    // Sembunyikan form detail pembayaran offline saat metode pembayaran diganti
                    paymentDetailsAndFormContainer.classList.add('hidden');

                    const selectedMethodId = parseInt(this.value);
                    // Cek apakah metode yang dipilih adalah Midtrans berdasarkan ID yang dikirim dari backend
                    if (selectedMethodId === midtransPaymentMethodId) {
                        // Jika Midtrans dipilih, ubah teks dan style tombol 'Lanjutkan Pembayaran'
                        lanjutkanPembayaranBtn.textContent = 'Bayar dengan Midtrans';
                        lanjutkanPembayaranBtn.classList.remove('bg-green-600', 'hover:bg-green-700', 'focus:ring-green-500');
                        lanjutkanPembayaranBtn.classList.add('bg-blue-600', 'hover:bg-blue-700', 'focus:ring-blue-500');
                        // Sembunyikan kontainer detail pembayaran offline karena Midtrans akan menggunakan popup
                        paymentDetailsAndFormContainer.classList.add('hidden');
                    } else {
                        // Jika metode lain dipilih, kembalikan tombol ke default dan siapkan untuk pembayaran offline
                        lanjutkanPembayaranBtn.textContent = 'Lanjutkan Pembayaran';
                        lanjutkanPembayaranBtn.classList.remove('bg-blue-600', 'hover:bg-blue-700', 'focus:ring-blue-500');
                        lanjutkanPembayaranBtn.classList.add('bg-green-600', 'hover:bg-green-700', 'focus:ring-green-500');
                        // Kontainer detail akan ditampilkan setelah tombol 'Lanjutkan' diklik
                    }
                });
            });

            // Event listener untuk tombol "Lanjutkan Pembayaran"
            lanjutkanPembayaranBtn.addEventListener('click', async function() { // Tambahkan async untuk menggunakan await
                let selectedMethod = document.querySelector('input[name="payment_method_id"]:checked');
                
                // Validasi awal: pastikan ada metode pembayaran yang dipilih
                if (!selectedMethod) {
                    alert('Mohon pilih metode pembayaran terlebih dahulu.');
                    return;
                }

                const selectedMethodId = parseInt(selectedMethod.value);
                // Ambil nama metode pembayaran dalam huruf kecil untuk perbandingan yang tidak sensitif kapitalisasi
                const selectedMethodName = selectedMethod.dataset.name ? selectedMethod.dataset.name.toLowerCase() : '';

                // --- Log Debugging untuk Membantu Identifikasi Masalah ---
                console.log('Midtrans Payment Method ID (dari backend):', midtransPaymentMethodId);
                console.log('Midtrans Payment Method Code (dari backend):', midtransPaymentMethodCode);
                console.log('Selected Method ID:', selectedMethodId);
                console.log('Selected Method Name:', selectedMethodName);
                // --- Akhir Log Debugging ---

                let isMidtrans = false; // Flag untuk menandai apakah metode yang dipilih adalah Midtrans

                // Logika untuk menentukan apakah metode yang dipilih adalah Midtrans:
                // 1. Cek apakah ID Midtrans dari backend valid DAN cocok dengan ID metode yang dipilih.
                // 2. JIKA ID tidak tersedia atau tidak cocok, cek apakah kode Midtrans diatur di backend
                //    DAN nama metode yang dipilih mengandung kata 'midtrans'. Ini adalah fallback.
                if (midtransPaymentMethodId !== null && selectedMethodId === midtransPaymentMethodId) {
                    isMidtrans = true; // Metode Midtrans dikenali berdasarkan ID
                } else if (midtransPaymentMethodCode.toLowerCase().includes('midtrans') || selectedMethodName.includes('midtrans')) {
                    // Fallback: Jika ID Midtrans bermasalah, tapi kode atau nama mengindikasikan Midtrans,
                    // kita anggap sebagai Midtrans.
                    isMidtrans = true;
                }

                if (isMidtrans) {
                    // --- Logika Khusus untuk Pembayaran Midtrans ---
                    // Nonaktifkan tombol untuk mencegah klik ganda saat memproses
                    this.disabled = true;
                    this.textContent = 'Memproses Pembayaran Midtrans...'; // Ubah teks tombol
                    // Ubah style tombol menjadi biru untuk menandakan ini adalah alur Midtrans
                    this.classList.remove('bg-green-600', 'hover:bg-green-700', 'focus:ring-green-500');
                    this.classList.add('bg-blue-600', 'hover:bg-blue-700', 'focus:ring-blue-500');

                    const paymentType = document.querySelector('input[name="payment_type_selection"]:checked').value; // Ambil tipe pembayaran (DP/Lunas)
                    const amountToPay = paymentType === 'dp' ? amountToPayForDp : amountToPayForFull; // Tentukan jumlah yang harus dibayar

                    try {
                        // Panggil endpoint backend untuk membuat token Snap Midtrans
                        const response = await fetch("{{ route('midtrans.createSnapToken', $booking->id) }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                // Ambil CSRF token dari meta tag untuk keamanan
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            // Kirim detail pembayaran yang diperlukan ke backend
                            body: JSON.stringify({
                                payment_type: paymentType,
                                amount: amountToPay,
                            })
                        });

                        const data = await response.json(); // Parse respons JSON dari backend

                        if (response.ok && data.snap_token) {
                            // Jika token Midtrans berhasil dibuat oleh backend, buka popup Snap Midtrans
                            snap.pay(data.snap_token, {
                                onSuccess: function(result) {
                                    // Panggil ini saat pembayaran berhasil
                                    alert("Pembayaran Berhasil!");
                                    // Redirect ke halaman detail booking setelah sukses
                                    window.location.href = "{{ route('booking.show', $booking->id) }}";
                                    console.log('Midtrans onSuccess:', result);
                                },
                                onPending: function(result) {
                                    // Panggil ini saat pembayaran menunggu konfirmasi
                                    alert("Menunggu pembayaran Anda!");
                                    window.location.href = "{{ route('booking.show', $booking->id) }}"; // Redirect ke halaman detail booking
                                    console.log('Midtrans onPending:', result);
                                },
                                onError: function(result) {
                                    // Panggil ini saat terjadi error pada pembayaran
                                    alert("Pembayaran Gagal!");
                                    window.location.href = "{{ route('booking.show', $booking->id) }}"; // Redirect ke halaman detail booking
                                    console.log('Midtrans onError:', result);
                                },
                                onClose: function() {
                                    window.location.href = "{{ route('booking.cancelGet', $booking->id) }}";
                                }
                            });
                        } else {
                            // Tangani jika terjadi error saat mendapatkan token Midtrans dari backend
                            alert(data.message || 'Gagal mendapatkan token Midtrans.');
                            this.disabled = false; // Aktifkan kembali tombol
                            this.textContent = 'Bayar dengan Midtrans'; // Kembalikan teks tombol
                        }
                    } catch (error) {
                        // Tangani error jaringan atau masalah parsing JSON
                        console.error('Error saat memproses pembayaran Midtrans:', error);
                        alert('Terjadi kesalahan saat memproses pembayaran Midtrans.');
                        this.disabled = false; // Aktifkan kembali tombol
                        this.textContent = 'Bayar dengan Midtrans'; // Kembalikan teks tombol
                    }
                    // --- Akhir Logika Pembayaran Midtrans ---

                } else {
                    // --- Logika untuk Pembayaran Offline (jika bukan Midtrans) ---
                    // Tampilkan detail metode pembayaran offline yang dipilih
                    displaySelectedMethodDetails(selectedMethod);
                    // Tampilkan kontainer yang berisi detail dan form upload bukti pembayaran
                    paymentDetailsAndFormContainer.classList.remove('hidden');
                    // Scroll ke kontainer form agar terlihat oleh pengguna
                    paymentDetailsAndFormContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    
                    // Pastikan tombol kembali ke style default untuk pembayaran offline
                    this.textContent = 'Lanjutkan Pembayaran';
                    this.classList.remove('bg-blue-600', 'hover:bg-blue-700', 'focus:ring-blue-500');
                    this.classList.add('bg-green-600', 'hover:bg-green-700', 'focus:ring-green-500');
                    // --- Akhir Logika Pembayaran Offline ---
                }
            });

            // ----- Initial Setup -----
            updatePaymentAmounts(); // Atur jumlah pembayaran awal saat halaman dimuat
            updatePaymentDetailsSelection(); // Atur visibilitas tombol "Lanjutkan Pembayaran" awal

            // --- Logika untuk Menangani Hasil Simulasi Pembayaran (jika ada parameter di URL) ---
            // Cek apakah ada parameter 'simulated_payment_success' di URL
            const urlParams = new URLSearchParams(window.location.search);
            const simulatedSuccess = urlParams.get('simulated_payment_success');
            
            if (simulatedSuccess === '1') {
                // Jika simulasi berhasil, hapus parameter dari URL agar tidak terpicu lagi saat refresh
                urlParams.delete('simulated_payment_success');
                history.replaceState(null, '', window.location.pathname + (urlParams.toString() ? '?' + urlParams.toString() : ''));

                // Ambil data simulasi dari session Laravel (pastikan ini sudah di-set oleh controller simulasi)
                const simulatedBookingId = {{ Js::from(Session::get('simulated_booking_id')) }};
                const simulatedPaymentType = {{ Js::from(Session::get('simulated_payment_type')) }};
                const simulatedPaymentMethodId = {{ Js::from(Session::get('simulated_payment_method_id')) }};

                // Pastikan data simulasi valid dan sesuai dengan booking yang sedang dilihat
                if (simulatedBookingId == bookingId) {
                    // Setel pilihan tipe pembayaran berdasarkan data simulasi
                    if (simulatedPaymentType) {
                        const targetRadioType = document.querySelector(`input[name="payment_type_selection"][value="${simulatedPaymentType}"]`);
                        if (targetRadioType) {
                            targetRadioType.checked = true;
                            updatePaymentAmounts(); // Perbarui jumlah pembayaran sesuai pilihan baru
                        }
                    }

                    // Setel pilihan metode pembayaran dan tampilkan form detail/upload bukti
                    if (simulatedPaymentMethodId) {
                        const targetRadioMethod = document.querySelector(`input[name="payment_method_id"][value="${simulatedPaymentMethodId}"]`);
                        if (targetRadioMethod) {
                            targetRadioMethod.checked = true;
                            displaySelectedMethodDetails(targetRadioMethod); // Tampilkan detail metode yang dipilih
                            paymentDetailsAndFormContainer.classList.remove('hidden');
                            paymentDetailsAndFormContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            lanjutkanPembayaranBtn.classList.add('hidden'); // Sembunyikan tombol 'Lanjutkan' jika form sudah muncul
                        }
                    }
                }
                // Hapus data simulasi dari session setelah digunakan untuk mencegah duplikasi
                // Perlu dipastikan bahwa Session::forget() dapat dipanggil di konteks Js::from
                // Jika tidak, ini mungkin perlu dilakukan di sisi server setelah respons dikirim.
                // Untuk sementara, kita asumsikan ini hanya untuk referensi di sisi klien.
                // {{ Js::from(Session::forget('simulated_booking_id')) }};
                // {{ Js::from(Session::forget('simulated_payment_type')) }};
                // {{ Js::from(Session::forget('simulated_payment_method_id')) }};
            } else {
                // Jika tidak ada parameter simulasi, atur visibilitas tombol awal secara normal
                updatePaymentDetailsSelection();
            }
        });
    </script>
    @endpush
</x-app-layout>
