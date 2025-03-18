<?php

namespace Riftweb\Form\Exceptions;

use Exception;
class MissingAssetsException extends Exception
{
    public function __construct()
    {
        parent::__construct("RIFT Form assets not found. Please run \"npm run dev\" to compile the assets.", 404);
    }
}
