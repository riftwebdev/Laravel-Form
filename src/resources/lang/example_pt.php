<?php


/* Parameters for Notifications */
$notificationParams = [
    'regular' => [
        'prefix' => 'O',
        'prefixMultiple' => 'Os',
        'name' => 'Exemplo',
        'nameMultiple' => 'Exemplos',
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
                'description' => $notificationParams['ucfirst']['prefix'] . " " . $notificationParams['lowerCase']['name'] . " foi adicionado(a) com sucesso.",
            ],
            'error' => [
                'title' => 'Erro',
                'description' => "Não foi possível adicionar " . $notificationParams['lowerCase']['prefix'] . " " . $notificationParams['lowerCase']['name'] . '.',
            ],
        ],
        'patch' => [
            'success' => [
                'title' => $notificationParams['ucfirst']['name'] . ' Atualizado(a)',
                'description' => "Os dados deste(a) " . $notificationParams['lowerCase']['name'] . " foram atualizados(as) com sucesso.",
            ],
            'error' => [
                'title' => 'Erro',
                'description' => "Não foi possível alterar este(a) " . $notificationParams['lowerCase']['name'] . ". Tente novamente mais tarde.",
            ],
            'warning' => [
                'title' => "Atualizar " . $notificationParams['ucfirst']['name'],
                'description' => "Deseja alterar os dados deste(a) " . $notificationParams['ucfirst']['name'] . "? Esta ação é irreversível.",
                'button' => 'Guardar'
            ]
        ],
        'put' => [
            'success' => [
                'title' => $notificationParams['ucfirst']['name'] . ' Atualizado(a)',
                'description' => "Os dados deste(a) " . $notificationParams['lowerCase']['name'] . " foram atualizados(as) com sucesso.",
            ],
            'error' => [
                'title' => 'Erro',
                'description' => "Não foi possível alterar este(a) " . $notificationParams['lowerCase']['name'] . ". Tente novamente mais tarde.",
            ],
            'warning' => [
                'title' => "Atualizar " . $notificationParams['ucfirst']['name'],
                'description' => "Deseja alterar os dados deste(a) " . $notificationParams['ucfirst']['name'] . "? Esta ação é irreversível.",
                'button' => 'Guardar'
            ]
        ],
        'delete' => [
            'success' => [
                'title' => $notificationParams['ucfirst']['name'] . " Eliminado(a)",
                'description' => "Os dados deste(a) " . $notificationParams['lowerCase']['name'] . " foram eliminados permanentemente.",
            ],
            'error' => [
                'title' => 'Erro',
                'description' => "Não foi possível eliminar os dados deste(a) " . $notificationParams['lowerCase']['name'] . ". Tente novamente mais tarde.",
            ],
            'warning' => [
                'title' => 'Eliminar ' . $notificationParams['ucfirst']['name'],
                'description' => "Deseja eliminar permanentemente os dados deste(a) " . $notificationParams['ucfirst']['name'] . "? Esta ação é irreversível.",
                'button' => 'Eliminar'
            ]
        ]
    ]
];
