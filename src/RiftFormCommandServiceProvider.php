<?php

namespace Riftweb\Form;

use Illuminate\Support\ServiceProvider;
use Riftweb\Form\Console\Commands\GenerateFormTranslationCommand;
use Riftweb\Form\Console\Commands\CompileAssetsCommand;

class RiftFormCommandServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->commands([
            GenerateFormTranslationCommand::class,
            CompileAssetsCommand::class
        ]);
    }

    public function boot()
    {
    }
}