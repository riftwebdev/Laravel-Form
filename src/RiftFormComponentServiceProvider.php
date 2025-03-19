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
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'riftweb-form-component');

        Blade::component('rift-form-component', RiftFormComponent::class);
    }
}