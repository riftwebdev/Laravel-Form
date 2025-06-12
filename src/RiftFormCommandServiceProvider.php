<?php

namespace Riftweb\Form;

use Illuminate\Support\ServiceProvider;
use Riftweb\Form\Console\Commands\CompileAssetsCommand;
use Riftweb\Form\Console\Commands\GenerateFormTranslationCommand;

class RiftFormCommandServiceProvider extends ServiceProvider
{
    public function register(): void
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