<?php

namespace Riftweb\Form;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Riftweb\Form\View\Components\RiftFormComponent;

class RiftFormComponentServiceProvider extends ServiceProvider
{

    public function register()
    {
    }
    public function boot()
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'rift-form-component');

        Blade::component(RiftFormComponent::class, 'rift-form-component');
    }
}