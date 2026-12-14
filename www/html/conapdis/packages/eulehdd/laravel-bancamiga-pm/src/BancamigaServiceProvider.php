<?php

namespace Eulehdd\Bancamiga;

use Illuminate\Support\ServiceProvider;

class BancamigaServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/../config/bancamiga.php', 'bancamiga');
        $this->app->bind('bancamiga', function () {
            return new BancamigaService();
        });
    }

    public function boot()
    {
        $this->publishes([
            __DIR__.'/../config/bancamiga.php' => config_path('bancamiga.php'),
        ], 'config');

        $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
    }
}
