<?php

namespace Riftweb\Form\Exceptions;

use Exception;

class InvalidParametersException extends Exception
{
    public function __construct(?string $message = null, int $code = 500, ?Exception $previous = null)
    {
        $errorMessage = "Invalid parameters passed to @riftForm directive";
        $errorMessage .= ' Received [' . $message . ']';
        $errorMessage .= ' Expected [URL, Method, Type]';

        parent::__construct($errorMessage, $code, $previous);
    }
}
