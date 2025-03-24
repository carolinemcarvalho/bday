<?php

$menu = [
    // [
    //     'text' => '<i class="fas fa-home"></i> Home',
    //     'url' => '/',
    //     'can' => 'user'
    // ],
    // [
    //     'text' => 'Cancelados',
    //     'url' => '/cancelados',
    //     'can' => 'gerente'
    // ],
    [
        'text' => '<i class="fas fa-inbox"></i> Recebimento de e-mail',
        'url' => '/bday/opcoes-email',
        'can' => 'user'
    ],
    [
        'text' => '<i class="fas fa-ban"></i> Não querem receber e-mails',
        'url' => 'bday/nao-incluidos',
        'can' => 'gerente'
    ],
    [
        'text' => '<i class="fas fa-users"></i> Vínculos ativos',
        'url' => '/bday/vinculos-ativos',
        'can' => 'gerente'
    ],
    [
        'text' => '<i class="fas fa-list-ol"></i> Prioridade de vínculos',
        'url' => '/bday/vinculos-prioridade',
        'can' => 'gerente'
    ]
];

$right_menu = [
    [
        'text' => '<i class="fas fa-pen"></i> Templates',
        'url' => '/templates',
        'can' => 'gerente'
    ],
    [
        // menu utilizado para views da biblioteca senhaunica-socialite.
        'key' => 'senhaunica-socialite',
    ]
    // [
    //     'text' => '<i class="fas fa-cog"></i>',
    //     'title' => 'Configurações',
    //     'target' => '_blank',
    //     'url' => config('app.url') . '/item1',
    //     'align' => 'right',
    //     'can' => 'admin',
    // ],
];


return [
    # valor default para a tag title, dentro da section title.
    # valor pode ser substituido pela aplicação.
    'title' => config('app.name'),

    # USP_THEME_SKIN deve ser colocado no .env da aplicação
    'skin' => env('USP_THEME_SKIN', 'uspdev'),

    # chave da sessão. Troque em caso de colisão com outra variável de sessão.
    'session_key' => 'laravel-usp-theme',

    # usado na tag base, permite usar caminhos relativos nos menus e demais elementos html
    # na versão 1 era dashboard_url
    'app_url' => config('app.url'),

    # login e logout
    'logout_method' => 'POST',
    'logout_url' => 'logout',
    'login_url' => 'login',

    # menus
    'menu' => $menu,
    'right_menu' => $right_menu,
];
