<?php

namespace App\Providers;

use App\Models\ContactMessage;
use App\Models\QuoteRequest;
use App\Support\Site;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        app()->setLocale('es');
        \Carbon\Carbon::setLocale('es');

        // Configuración del sitio disponible en todas las vistas como $site y $settings.
        View::composer(['layouts.*', 'public.*', 'partials.*', 'admin.*', 'auth.*'], function ($view) {
            $values = Site::all();

            $view->with('site', $values);

            if (!array_key_exists('settings', $view->getData())) {
                $view->with('settings', $values);
            }
        });

        // Al cambiar contenido se renueva la caché del sitio.
        foreach ([\App\Models\SiteSetting::class, \App\Models\ServiceItem::class] as $model) {
            $model::saved(fn () => Site::flush());
            $model::deleted(fn () => Site::flush());
        }

        // Contadores para el menú del panel.
        View::composer('layouts.admin', function ($view) {
            $counts = ['messages' => 0, 'quotes' => 0];

            try {
                $counts['messages'] = ContactMessage::where('is_read', false)->count();

                $counts['quotes'] = QuoteRequest::where('status', 'nuevo')->count();
            } catch (Throwable) {
                //
            }

            $view->with('adminCounts', $counts);
        });
    }
}
