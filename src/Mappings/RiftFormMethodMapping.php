<?php

namespace Riftweb\Form\Mappings;

use Riftweb\Form\Exceptions\InvalidMethodException;

class RiftFormMethodMapping
{
    public const AVAILABLE_FORM_METHODS = [
        'GET',
        'POST'
    ];
    public const AVAILABLE_LARAVEL_METHODS = [
        'GET',
        'POST',
        'PUT',
        'PATCH',
        'DELETE'
    ];

    public const AVAILABLE_ACTIONS = [
        'INDEX',
        'GET',
        'STORE',
        'UPDATE',
        'PATCH',
        'PUT',
        'DESTROY',
        'DELETE'
    ];

    public function normalizeAction($action): string
    {
        throw_if(
            !in_array($action, self::AVAILABLE_ACTIONS),
            new InvalidMethodException($action)
        );

        return match ($action) {
            'GET' => 'INDEX',
            'STORE' => 'STORE',
            'UPDATE' => 'PATCH',
            'DESTROY' => 'DELETE',
            default => $action
        };
    }

    public function getFormMethodFromAction($action): string
    {
        return match ($action) {
            'INDEX' => 'GET',
            'STORE', 'PATCH', 'PUT', 'DELETE' => 'POST',
            default => $action
        };
    }

    public function getLaravelMethodFromAction($action): ?string
    {
        return match ($action) {
            'PATCH' => 'PATCH',
            'PUT' => 'PUT',
            'DESTROY' => 'DELETE',
            default => null
        };
    }
}