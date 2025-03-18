<?php

namespace Riftweb\Form;

use Illuminate\Support\ServiceProvider;
use Riftweb\Form\Console\Commands\GenerateFormTranslationCommand;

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