<?php

namespace App\Providers;

use App\View\Composers\HeaderComposer;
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
        // Automatically inject dynamic SEO + Header DB data into layout & header partials
        View::composer([
            'layouts.app',
            'partials.seo-head',
            'partials.header',
        ], HeaderComposer::class);
    }
}