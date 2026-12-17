<?php

namespace App\Providers;

use App\Models\SiteLink;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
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
        View::composer('components.footer', function ($view): void {
            $systemLinks = SiteLink::query()
                ->where('is_active', true)
                ->where('group', 'sistem-informasi')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(['label', 'url'])
                ->map(fn (SiteLink $link) => ['label' => $link->label, 'url' => $link->url])
                ->values()
                ->all();

            $view->with('footer', [
                'institution' => 'Politeknik Negeri Banjarmasin',
                'tagline' => 'Portal Informasi Resmi Institusi Pendidikan Tinggi Vokasi.',
                'address' => 'Jalan Brigjen H. Hasan Basri, Banjarmasin, Kalimantan Selatan',
                'phone' => '(0511) 3305052',
                'email' => 'info@poliban.ac.id',
                'system_links' => $systemLinks,
            ]);
        });
    }
}
