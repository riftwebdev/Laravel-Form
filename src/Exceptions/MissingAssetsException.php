<?php

namespace Riftweb\Form\Exceptions;

use Exception;
class MissingAssetsException extends Exception
{
    public function __construct()
    {
        parent::__construct("RIFT Form assets not found. Please php artisan vendor:publish --tag=laravel-assets", 400);
    }
}
