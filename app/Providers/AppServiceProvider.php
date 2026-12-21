<?php
// GasPrint | Bagian Raisya


namespace App\Providers;

use App\Observers\OrderObserver;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (config('preview.enabled') && str_ends_with(request()->getHost(), '.preview.chatgpt.site')) {
            request()->server->set('HTTPS', 'on');
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // Pagination memakai tampilan Bootstrap 5.
        Paginator::useBootstrapFive();

        // Notifikasi otomatis saat status pesanan berubah.
        // class_exists: aman walau model Order (milik Naila) belum di-merge.
        if (class_exists(\App\Models\Order::class)) {
            \App\Models\Order::observe(OrderObserver::class);
        }
    }
}
