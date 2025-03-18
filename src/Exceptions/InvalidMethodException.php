<?php

namespace Riftweb\Form\Exceptions;

use Exception;
use Riftweb\Form\RiftFormViewDirectiveServiceProvider;

class InvalidMethodException extends Exception
{
    public function __construct($message = null, $code = 500, Exception $previous = null)
    {
        $errorMessage = "Invalid Laravel Method passed to @riftForm directive.";
        $errorMessage .= ' Received [' . $message . ']';
        $errorMessage .= ' Available [' . implode(', ', RiftFormViewDirectiveServiceProvider::LARAVEL_METHODS_MAPPING) . ']';

        parent::__construct($errorMessage, $code, $previous);
    }
}
