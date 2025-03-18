<?php

namespace Riftweb\Form;

use Illuminate\Support\ServiceProvider;
class RiftFormCommandServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->commands([
            GenerateFormTranslationCommand::class,
        ]);
    }

    public function boot()
    {
    }
}