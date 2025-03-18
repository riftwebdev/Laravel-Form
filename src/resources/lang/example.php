<?php


/* Parameters for Notifications */
$notificationParams = [
    'regular' => [
        'prefix' => 'The',
        'prefixMultiple' => 'The',
        'name' => 'Example',
        'nameMultiple' => 'Examples',
    ]
];

foreach ($notificationParams['regular'] as $key => $value) {
    $notificationParams['lowerCase'][$key] = str($value)->lower();
}

foreach ($notificationParams['regular'] as $key => $value) {
    $notificationParams['upperCase'][$key] = ucfirst($value);
}

foreach ($notificationParams['regular'] as $key => $value) {
    $notificationParams['ucfirst'][$key] = ucfirst($value);
}
/* End parameters for Notifications */

return [
    'notifications' => [
        'store' => [
            'success' => [
                'title' => $notificationParams['ucfirst']['name'],
                'description' => $notificationParams['ucfirst']['prefix'] . " " . $notificationParams['lowerCase']['name'] . " has been successfully created.",
            ],
            'error' => [
                'title' => 'Error',
                'description' => "Unable to create " . $notificationParams['lowerCase']['prefix'] . " " . $notificationParams['lowerCase']['name'] . '.',
            ],
        ],
        'patch' => [
            'success' => [
                'title' => $notificationParams['ucfirst']['name'] . ' Updated',
                'description' => "The data of this " . $notificationParams['lowerCase']['name'] . " has been successfully updated.",
            ],
            'error' => [
                'title' => 'Error',
                'description' => "Unable to change this " . $notificationParams['lowerCase']['name'] . ". Please try again later.",
            ],
            'warning' => [
                'title' => "Update " . $notificationParams['ucfirst']['name'],
                'description' => "Do you want to change the data of this " . $notificationParams['ucfirst']['name'] . "? This action is irreversible.",
                'button' => 'Save'
            ]
        ],
        'put' => [
            'success' => [
                'title' => $notificationParams['ucfirst']['name'] . ' Updated',
                'description' => "The data of this " . $notificationParams['lowerCase']['name'] . " has been successfully updated.",
            ],
            'error' => [
                'title' => 'Error',
                'description' => "Unable to change this " . $notificationParams['lowerCase']['name'] . ". Please try again later.",
            ],
            'warning' => [
                'title' => "Update " . $notificationParams['ucfirst']['name'],
                'description' => "Do you want to change the data of this " . $notificationParams['ucfirst']['name'] . "? This action is irreversible.",
                'button' => 'Save'
            ]
        ],
        'delete' => [
            'success' => [
                'title' => $notificationParams['ucfirst']['name'] . " Deleted",
                'description' => "The data of this " . $notificationParams['lowerCase']['name'] . " has been permanently deleted.",
            ],
            'error' => [
                'title' => 'Error',
                'description' => "Unable to delete the data of this " . $notificationParams['lowerCase']['name'] . ". Please try again later.",
            ],
            'warning' => [
                'title' => 'Delete ' . $notificationParams['ucfirst']['name'],
                'description' => "Do you want to permanently delete the data of this " . $notificationParams['ucfirst']['name'] . "? This action is irreversible.",
                'button' => 'Delete'
            ]
        ]
    ]
];
