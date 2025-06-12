<?php

namespace Riftweb\Form\Exceptions;

use Exception;
use Riftweb\Form\Mappings\RiftFormMethodMapping;

class InvalidMethodException extends Exception
{
    public function __construct(?string $message = null, int $code = 500, ?Exception $previous = null)
    {
        $errorMessage = "Invalid Form Action passed.";
        $errorMessage .= ' Received [' . $message . ']';
        $errorMessage .= ' Available [' . implode(', ', RiftFormMethodMapping::AVAILABLE_ACTIONS) . ']';

        parent::__construct($errorMessage, $code, $previous);
    }
}
