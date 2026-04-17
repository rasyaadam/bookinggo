<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;

use App\Models\Lapangan;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page with a list of available lapangans, optionally filtered by type.
     */
    public function index(Request $request)
    {
        $query = $request->input('query');
        $alamat = $request->input('alamat');
        $type = $request->input('type'); // Ambil filter tipe olahraga

        // Daftar kabupaten/kota di Jawa Tengah + Nama Populer (Purwokerto, Solo)
        $alamats = collect([
            'Banjarnegara', 'Banyumas', 'Batang', 'Blora', 'Boyolali',
            'Brebes', 'Cilacap', 'Demak', 'Grobogan', 'Jepara', 'Karanganyar',
            'Kebumen', 'Kendal', 'Klaten', 'Kudus', 'Magelang', 'Pati', 'Pekalongan',
            'Pemalang', 'Purbalingga', 'Purworejo', 'Purwokerto', 'Rembang', 'Salatiga', 'Semarang',
            'Solo', 'Sragen', 'Sukoharjo', 'Surakarta', 'Tegal', 'Temanggung', 'Wonogiri', 'Wonosobo',
        ])->sort()->values();

        // Ambil semua tipe olahraga unik dari database untuk filter kategori
        $sportTypes = Lapangan::approved()
            ->select('type')
            ->distinct()
            ->pluck('type');

        // Selalu ambil Lapangan Pilihan (Featured Lapangans)
        $featuredLapangans = Lapangan::approved()->where('is_pilihan', true)->latest()->take(6)->withCount('bookings')->get();

        // Hitung total lapangan pilihan yang tersedia
        $totalFeaturedLapangansCount = Lapangan::approved()
            ->where('is_pilihan', true)
            ->count();

        // Selalu ambil Lapangan Terbaru (Latest Lapangans)
        $latestLapangans = Lapangan::approved()->where('is_pilihan', false)->latest()->take(3)->withCount('bookings')->get();

        $lapanganSearchQuery = Lapangan::approved(); 
        $is_search = $query || $alamat || $type;

        // Jika mode pencarian atau filter kategori aktif
        if ($is_search) {
            $locationAliases = [
                'purwokerto' => 'banyumas',
                'solo' => 'surakarta',
                'surakarta' => 'solo',
                'banyumas' => 'purwokerto'
            ];

            // Filter berdasarkan Nama/Kata Kunci
            if ($query) {
                $queryLower = strtolower($query);
                $querySearchTerms = [$queryLower];
                
                // Jika keyword adalah nama lokasi yang punya alias, tambahkan aliasnya ke pencarian
                if (array_key_exists($queryLower, $locationAliases)) {
                    $querySearchTerms[] = $locationAliases[$queryLower];
                }

                $lapanganSearchQuery->where(function ($q) use ($querySearchTerms) {
                    foreach ($querySearchTerms as $term) {
                        $q->orWhereRaw('LOWER(name) LIKE ?', ['%' . $term . '%'])
                          ->orWhereRaw('LOWER(type) LIKE ?', ['%' . $term . '%'])
                          ->orWhereRaw('LOWER(alamat) LIKE ?', ['%' . $term . '%']);
                    }
                });
            }

            // Filter berdasarkan Lokasi (Dropdown)
            if ($alamat) {
                $searchTerms = [strtolower($alamat)];
                if (array_key_exists(strtolower($alamat), $locationAliases)) {
                    $searchTerms[] = $locationAliases[strtolower($alamat)];
                }

                $lapanganSearchQuery->where(function ($q) use ($searchTerms) {
                    foreach ($searchTerms as $term) {
                        $q->orWhereRaw('LOWER(alamat) LIKE ?', ['%' . $term . '%']);
                    }
                });
            }

            // Filter berdasarkan Tipe Olahraga (Kategori)
            if ($type) {
                $lapanganSearchQuery->where('type', $type);
            }
        }
        
        // Ambil hasil pencarian atau semua lapangan jika tidak ada pencarian aktif
        $lapangans = $lapanganSearchQuery->withCount('bookings')->get();

        return view('pelanggan.home', [
            'lapangans' => $lapangans,
            'featuredLapangans' => $featuredLapangans,
            'latestLapangans' => $latestLapangans,
            'is_search' => $is_search,
            'alamats' => $alamats,
            'sportTypes' => $sportTypes, // Pass tipe olahraga ke view
            'old_query' => $query,
            'old_alamat' => $alamat,
            'old_type' => $type, // Pass tipe yang dipilih sebelumnya
            'totalFeaturedLapangansCount' => $totalFeaturedLapangansCount,
        ]);
    }

    /**
     * Handle AJAX request to filter lapangans and return the list as a partial view.
     */
    public function filter(Request $request)
    {
        $lapanganQuery = Lapangan::approved();

        // Check if a 'type' filter is present in the request and it's not 'all'
        if ($request->has('type') && $request->input('type') !== 'all') {
            $lapanganQuery->where('type', $request->input('type'));
        }

        // Get the results
        $lapangans = $lapanganQuery->get();

        // Return the partial view with the filtered lapangans
        return view('pelanggan.lapangan._list', compact('lapangans'));
    }

    /**
     * Display the about us page.
     */
    public function about()
    {
        return view('tentang');
    }

    /**
     * Display the lapango information page.
     */
    public function lapangoInfo()
    {
        // Ambil ulasan secara acak dengan rating tinggi (4 atau 5)
        $testimonials = \App\Models\Review::with(['user', 'lapangan'])
            ->where('rating', '>=', 4)
            ->whereNull('parent_id') // Hanya ambil ulasan utama, bukan balasan/reply
            ->inRandomOrder()
            ->take(6)
            ->get();

        return view('lapango.info', compact('testimonials'));
    }


    public function terms()
    {
        return view('syarat');
    }

    /**
     * Menampilkan semua lapangan yang ditandai sebagai 'pilihan'.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function allFeaturedLapangans(Request $request)
    {
        $lapangans = Lapangan::approved()
            ->where('is_pilihan', true)
            ->latest()
            ->withCount('bookings')
            ->paginate(9); // Sesuaikan jumlah item per halaman sesuai kebutuhan

        return view('pelanggan.lapangan.featured', compact('lapangans'));
    }
}
