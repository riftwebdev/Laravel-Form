<?php

namespace Riftweb\Form;

use Illuminate\Support\ServiceProvider;
class RiftFormServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->register(RiftFormConfigServiceProvider::class);
        $this->app->register(RiftFormAssetsDirectiveServiceProvider::class);
        $this->app->register(RiftFormCommandServiceProvider::class);
        $this->app->register(RiftFormViewDirectiveServiceProvider::class);
    }
    public function boot()
    {
    }
}