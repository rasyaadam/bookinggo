<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;

use App\Models\Lapangan;
use Illuminate\Http\Request;

class LapanganController extends Controller
{
    private $jawaTengahLocations = [
        'Banjarnegara', 'Purbalingga', 'Banyumas', 'Cilacap', 'Kebumen',
        'Purworejo', 'Magelang', 'Temanggung', 'Wonosobo', 'Semarang',
        'Salatiga', 'Surakarta', 'Boyolali', 'Klaten', 'Sragen',
        'Karanganyar', 'Wonogiri', 'Sukoharjo', 'Kudus', 'Jepara',
        'Pati', 'Rembang', 'Blora', 'Demak', 'Grobogan',
        'Pemalang', 'Pekalongan', 'Batang', 'Brebes', 'Tegal',
    ];

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil data lapangan yang approved beserta rata-rata ratingnya
        // Menggunakan withAvg untuk menghitung rata-rata rating dari relasi 'reviews'
        $lapangans = Lapangan::with(['reviews', 'owner'])->withAvg('reviews', 'rating')->withCount('reviews')->withCount('bookings')->where('status', 'approved')->paginate(15); // Mengambil data lapangan yang approved, relasi reviews, owner, rata-rata rating, dan jumlah ulasan dengan paginasi 15 item per halaman

        return view('pelanggan.lapangan.index', compact('lapangans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Basic validation for image
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'alamat' => 'required|string',
            'description' => 'nullable|string',
            'price_per_hour' => 'required|numeric|min:0',
            'fasilitas' => 'nullable|array',
            'operational_hours' => 'nullable|array',
        ]);

        $imageFile = $request->file('image');
        $imagePath = null; // Initialize to null

        // Log file presence for debugging
        Log::info('Image upload attempt for Lapangan.', [
            'has_file' => $imageFile !== null,
            'original_name' => $imageFile ? $imageFile->getClientOriginalName() : 'N/A',
            'file_size' => $imageFile ? $imageFile->getSize() : 'N/A',
            'mime_type' => $imageFile ? $imageFile->getMimeType() : 'N/A',
        ]);

        if ($imageFile && $imageFile->isValid()) {
            try {
                // Attempt to store the image
                // 'lapangans' is the subdirectory within the 'public' disk's root (storage/app/public)
                $imagePath = $imageFile->store('lapangans', 'public');
                Log::info('Image stored successfully.', ['path' => $imagePath]);
            } catch (\Exception $e) {
                // Log any exception that occurs during storage
                Log::error('Error storing image for Lapangan.', [
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                    'file_name' => $imageFile->getClientOriginalName(),
                ]);
                // Redirect back with an error message if storage fails
                return back()->withErrors(['image' => 'Gagal menyimpan gambar. Silakan coba lagi.']);
            }
        } else {
            Log::warning('Image file is invalid or not present in request for Lapangan upload.', [
                'request_files' => $request->allFiles(),
            ]);
            // If file is not valid or not present, return back with an error
            return back()->withErrors(['image' => 'File gambar tidak valid atau tidak ditemukan.']);
        }

        // Prepare data for Lapangan model
        $lapanganData = [
            'owner_id' => auth()->id(), // Assuming the logged-in user is the owner
            'name' => $validated['name'],
            'type' => $validated['type'],
            'alamat' => $validated['alamat'],
            'description' => $validated['description'] ?? null,
            'price_per_hour' => $validated['price_per_hour'],
            'fasilitas' => $validated['fasilitas'],
            'operational_hours' => $validated['operational_hours'],
            'image' => $imagePath, // Store the relative path (or null if upload failed)
            'status' => 'pending', // Default status for new uploads
        ];

        Lapangan::create($lapanganData);

        // Redirect back to the index page or a success page
        return redirect()->route('lapangan.index')->with('success', 'Lapangan pending approval.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Lapangan $lapangan)
    {
        return view('pelanggan.lapangan.show', compact('lapangan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Search for a listing of the resource.
     */
    public function search(Request $request)
    {
        // Ambil kata kunci pencarian dari request
        $keyword = $request->input('query');
        // Ambil daftar lokasi Jawa Tengah yang sudah ditentukan
        $jawaTengahLocations = $this->jawaTengahLocations;

        // Mulai query untuk mengambil data lapangan yang sudah disetujui
        $lapanganQuery = Lapangan::withCount('bookings')->where('status', 'approved');

        // Terapkan filter pencarian jika ada kata kunci yang dimasukkan
        if ($keyword) {
            // Bangun query gabungan untuk mencari di berbagai kolom
            $lapanganQuery->where(function ($query) use ($keyword) {
                // Ubah kata kunci menjadi huruf kecil agar pencarian tidak case-sensitive
                $lowerKeyword = strtolower($keyword);

                // Cari di kolom 'name' lapangan (case-insensitive, cocok sebagian)
                $query->whereRaw('lower(name) like ?', ['%' . $lowerKeyword . '%'])
                    // Atau cari berdasarkan pola dari kolom 'name' (sintaks ini tidak standar)
                    ->orWhereRaw('? like concat("%", lower(name), "%")', [$lowerKeyword])

                    // Cari di kolom 'type' lapangan (case-insensitive, cocok sebagian)
                    ->orWhereRaw('lower(type) like ?', ['%' . $lowerKeyword . '%'])
                    // Atau cari berdasarkan pola dari kolom 'type' (sintaks ini tidak standar)
                    ->orWhereRaw('? like concat("%", lower(type), "%")', [$lowerKeyword])

                    // Cari di kolom 'alamat' lapangan (case-insensitive, cocok sebagian)
                    ->orWhereRaw('lower(alamat) like ?', ['%' . $lowerKeyword . '%'])
                    // Atau cari berdasarkan pola dari kolom 'alamat' (sintaks ini tidak standar)
                    ->orWhereRaw('? like concat("%", lower(alamat), "%")', [$lowerKeyword])

                    // Cari di kolom 'lokasi' lapangan (case-insensitive, cocok sebagian)
                    ->orWhereRaw('lower(lokasi) like ?', ['%' . $lowerKeyword . '%'])
                    // Atau cari berdasarkan pola dari kolom 'lokasi' (sintaks ini tidak standar)
                    ->orWhereRaw('? like concat("%", lower(lokasi), "%")', [$lowerKeyword])

                    // Cari di kolom 'price_per_hour' (setelah diubah jadi teks, case-insensitive, cocok sebagian)
                    ->orWhereRaw('cast(price_per_hour as char) like ?', ['%' . $lowerKeyword . '%'])
                    // Atau cari berdasarkan pola dari kolom 'price_per_hour' (sintaks ini tidak standar)
                    ->orWhereRaw('? like concat("%", cast(price_per_hour as char), "%")', [$lowerKeyword])

                    // Cari juga berdasarkan nama pemilik (melalui relasi 'owner' ke tabel 'users')
                    ->orWhereHas('owner', function ($subQuery) use ($lowerKeyword) {
                        // Cari nama pemilik (case-insensitive, cocok sebagian)
                        $subQuery->whereRaw('lower(users.name) like ?', ['%' . $lowerKeyword . '%'])
                                 // Atau cari berdasarkan pola dari nama pemilik (sintaks ini tidak standar)
                                 ->orWhereRaw('? like concat("%", lower(users.name), "%")', [$lowerKeyword]);
                    });
            });
        }

        // Ambil semua hasil lapangan yang sesuai dengan query
        $lapangans = $lapanganQuery->get();

        // Kembalikan view 'lapangan.index' beserta data lapangan dan kata kunci pencarian
        return view('pelanggan.lapangan.index', compact('lapangans', 'keyword'));
    }

}
