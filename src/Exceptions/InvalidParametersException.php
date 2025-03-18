<?php

namespace Riftweb\Form\Exceptions;

use Exception;
class InvalidParametersException extends Exception
{
    public function __construct()
    {
        parent::__construct("Invalid parameters passed to @riftForm directive", 404);
    }
}
