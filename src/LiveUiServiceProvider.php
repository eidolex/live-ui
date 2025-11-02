<?php

namespace LiveUi;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class LiveUiServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadViewsFrom(__DIR__.'/resources/views', 'live-ui');

        Blade::componentNamespace('LiveUi\\Views\\Components', 'live-ui');
    }
}
