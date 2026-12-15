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
    View::composer([
        'layouts.app',
        'pages.*',
        'partials.seo-head',
        'partials.header',
        'partials.footer',
        'partials.home.*',
    ], HeaderComposer::class);
}
}