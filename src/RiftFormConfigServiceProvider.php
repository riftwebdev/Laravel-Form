<?php

namespace Riftweb\Form;

use Illuminate\Support\ServiceProvider;
class RiftFormConfigServiceProvider extends ServiceProvider
{
    public function register()
    {
    }
    public function boot()
    {
        $this->publishes([
            __DIR__ . '/Config/riftweb-form.php' => config_path('riftweb-form.php'),
        ], 'config');

        $this->mergeConfigFrom(
            __DIR__.'/../config/riftweb-form.php', // Path to your config file in the package
            'riftweb-form' // The config name that will be accessed globally
        );
    }
}