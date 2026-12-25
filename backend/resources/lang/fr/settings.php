<?php

return [

    'title' => 'Paramètres Système',
    'header' => 'Paramètres Système',
    'restricted' => 'Admin Principal uniquement',

    'description' =>
        'Cette section permet de configurer les paramètres globaux de la plateforme
         (sécurité, utilisateurs, règles métier et fonctionnement général).',

    'general' => [
        'title' => 'Paramètres généraux',
        'desc'  => 'Configuration globale de l’application.',
        'site_name' => 'Nom de la plateforme',
        'language'  => 'Langue par défaut',
        'maintenance' => 'Mode maintenance',
    ],

    'users' => [
        'title' => 'Utilisateurs & rôles',
        'desc'  => 'Gestion des accès et des permissions.',
        'roles' => 'Rôles administrateurs',
        'permissions' => 'Permissions et droits',
        'security' => 'Sécurité des comptes',
    ],

    'business' => [
        'title' => 'Paramètres métier',
        'desc'  => 'Règles liées aux devis et contrats.',
        'devis' => 'Gestion des devis',
        'contrats' => 'Gestion des contrats',
        'tarifs' => 'Tarification globale',
    ],

    'system' => [
        'title' => 'Système & sécurité',
        'desc'  => 'Surveillance et intégrité du système.',
        'logs' => 'Journalisation & activités',
        'backups' => 'Sauvegardes automatiques',
    ],

    'warning' =>
        'Toute modification incorrecte peut impacter le fonctionnement global du système.',
];
