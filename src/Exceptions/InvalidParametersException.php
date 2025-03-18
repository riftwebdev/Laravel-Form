<?php

namespace Riftweb\Form\Exceptions;

use Exception;
use Riftweb\Form\RiftFormViewDirectiveServiceProvider;

class InvalidParametersException extends Exception
{
    public function __construct($message = null, $code = 500, Exception $previous = null)
    {
        $errorMessage = "Invalid parameters passed to @riftForm directive";
        $errorMessage .= ' Received [' . $message . ']';
        $errorMessage .= ' Expected [URL, Method, Type]';
        parent::__construct($errorMessage, 500, $previous);
    }
}
