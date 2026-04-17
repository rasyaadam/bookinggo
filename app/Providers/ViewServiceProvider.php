<?php

namespace App\Providers;

use App\Http\View\Composers\NotificationComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['layouts.admin', 'layouts.owner', 'components.navbar'], NotificationComposer::class);

        // Share data khusus untuk layout Admin
        View::composer('layouts.admin', function ($view) {
            $view->with([
                'pendingFieldsCount' => \App\Models\Lapangan::where('status', 'pending')->count(),
            ]);
        });

        View::composer('components.navbar', function ($view) {
            $centralJavaLocations = [
                'Banjarnegara', 'Banyumas', 'Batang', 'Blora', 'Boyolali', 'Brebes', 'Cilacap', 'Demak', 'Grobogan', 'Jepara', 'Karanganyar',
                'Kebumen', 'Kendal', 'Klaten', 'Kudus', 'Magelang (Kota)', 'Magelang (Kabupaten)', 'Pati', 'Pekalongan (Kota)', 'Pekalongan (Kabupaten)',
                'Pemalang', 'Purbalingga', 'Purworejo', 'Rembang', 'Salatiga', 'Semarang (Kota)', 'Semarang (Kabupaten)', 'Sragen',
                'Sukoharjo', 'Surakarta', 'Tegal (Kota)', 'Tegal (Kabupaten)', 'Temanggung', 'Wonogiri', 'Wonosobo',
            ];
            sort($centralJavaLocations);

            $view->with([
                'types' => \App\Models\Lapangan::select('type')->distinct()->pluck('type'),
                'alamats' => $centralJavaLocations,
                'old_query' => request()->query('query'),
                'old_type' => request()->query('type'),
                'old_alamat' => request()->query('alamat'),
            ]);
        });
    }
}
