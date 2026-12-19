<?php

namespace App\Providers;

use App\View\Composers\HeaderComposer;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Force HTTPS on live Hostinger SSL domain
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // Bind global Header, Footer, Contact, Logos & SEO across all frontend pages + 404 error page
        View::composer([
            'layouts.app',
            'pages.*',
            'errors.*',
            'partials.seo-head',
            'partials.header',
            'partials.footer',
            'partials.home.*',
        ], HeaderComposer::class);
    }
}
