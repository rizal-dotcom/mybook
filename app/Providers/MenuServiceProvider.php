<?php

namespace App\Providers;

use App\Core\Menu\MenuBuilder;
use Illuminate\Support\ServiceProvider;

class MenuServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(MenuBuilder::class);
    }

    public function boot(): void
    {
    }
}