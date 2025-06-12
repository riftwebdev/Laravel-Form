<?php

namespace Riftweb\Form;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Riftweb\Form\View\Components\RiftFormComponent;

class RiftFormComponentServiceProvider extends ServiceProvider
{

    public function register(): void
    {
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/resources/views', 'rift-form-component');

        Blade::component(RiftFormComponent::class, 'rift-form-component');
    }
}