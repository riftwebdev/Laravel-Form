<?php

namespace Riftweb\Form\Exceptions;

use Exception;
use Riftweb\Form\RiftFormViewDirectiveServiceProvider;

class InvalidParametersException extends Exception
{
    public function __construct($message = null, $code = 500, Exception $previous = null)
    {
        $message = "Invalid parameters passed to @riftForm directive";
        $message .= ' Received [' . $message . ']';
        $message .= ' Expected [URL, Method, Type]';
        parent::__construct($message, 500, $previous);
    }
}
