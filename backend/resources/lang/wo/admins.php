<?php

return [
    'title' => 'Saytu Administrateur yi',

    'header' => [
        'title' => 'Administrateur yi',
        'new' => 'Administrateur bu bees',
    ],

    'table' => [
        'name' => 'Tur',
        'email' => 'Email',
        'role' => 'Rôle',
        'actions' => 'Jëf yi',
        'empty' => 'Amul administrateur bu ñu gis',
    ],

    'roles' => [
        'super' => 'Super Admin',
        'admin' => 'Admin',
    ],

    'actions' => [
        'edit' => 'Soppi',
        'delete' => 'Far',
        'confirm' => 'Far administrateur bii ?',
    ],

    'success' => 'Jëf ji am na ndam',

    // create
    'create' => [
        'title' => 'Sos administrateur',
        'header' => 'Administrateur bu bees',

        'fields' => [
            'name' => 'Tur',
            'email' => 'Email',
            'password' => 'Baatu jàll (Mot de passe)',
            'password_confirm' => 'Dëggal (Confirmation)',
        ],

        'access' => [
            'title' => 'Niwó bu jot',
            'admin' => 'Administrateur',
            'principal' => 'Administrateur Principal',
        ],

        'actions' => [
            'cancel' => 'Neenal',
            'save' => 'Denc',
        ],
    ],

    // edit
    'edit' => [
        'title' => 'Soppi administrateur',
        'header' => 'Soppi administrateur bi',

        'fields' => [
            'name' => 'Tur bu mat',
            'email' => 'Adresse email',
            'password' => 'Baatu jàll bu bees',
            'password_hint' => 'Bàyyi ko dara ngir wéy di jëfandikoo baatu jàll bu yàgg bi',
            'role' => 'Rôle ak ay privilèges',
        ],

        'roles' => [
            'admin' => 'Administrateur',
            'principal' => 'Administrateur Principal',
            'super' => 'Super Administrateur',
        ],

        'actions' => [
            'cancel' => 'Neenal',
            'update' => 'Yeesal',
        ],
    ],

    // messages
    'success' => [
        'created' => 'Administrateur bi sos nañu ko ak ndam.',
        'updated' => 'Administrateur bi yeesal nañu ko ak ndam.',
        'deleted' => 'Administrateur bi far nañu ko ak ndam.',
    ],

    'errors' => [
        'cannot_remove_last_super' => 'Mënul ñu dindi doxalin Super Administrateur bu mujj bi.',
        'cannot_delete_last_super' => 'Mënul ñu far Super Administrateur bu mujj bi.',
        'cannot_delete_self' => 'Mënul nga far sa bopp compte.',
        'forbidden' => 'Amul sañ-sañ ngir dugg fii.',
    ],
];
