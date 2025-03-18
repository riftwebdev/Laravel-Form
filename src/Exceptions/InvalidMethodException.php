<?php

namespace Riftweb\Form\Exceptions;

use Exception;
class InvalidMethodException extends Exception
{
    public function __construct()
    {
        parent::__construct("Invalid Laravel Method passed to @riftForm directive.", 400);
    }
}
