<?php

namespace Riftweb\Form;

use Illuminate\Support\ServiceProvider;
class RiftFormCommandServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->commands([
            GeneratePackageLanguageFile::class,
        ]);
    }

    public function boot()
    {
    }
}