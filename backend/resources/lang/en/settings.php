<?php

return [

    'title' => 'System Settings',
    'header' => 'System Settings',
    'restricted' => 'Principal Admin only',

    'description' =>
        'This section allows configuration of global platform settings
         (security, users, business rules, and system behavior).',

    'general' => [
        'title' => 'General settings',
        'desc'  => 'Global application configuration.',
        'site_name' => 'Platform name',
        'language'  => 'Default language',
        'maintenance' => 'Maintenance mode',
    ],

    'users' => [
        'title' => 'Users & roles',
        'desc'  => 'Access and permission management.',
        'roles' => 'Administrator roles',
        'permissions' => 'Permissions & rights',
        'security' => 'Account security',
    ],

    'business' => [
        'title' => 'Business settings',
        'desc'  => 'Rules related to quotes and contracts.',
        'devis' => 'Quotes management',
        'contrats' => 'Contracts management',
        'tarifs' => 'Global pricing',
    ],

    'system' => [
        'title' => 'System & security',
        'desc'  => 'Monitoring and system integrity.',
        'logs' => 'Logs & activity tracking',
        'backups' => 'Automatic backups',
    ],

    'warning' =>
        'Any incorrect change may affect the overall system operation.',
];
