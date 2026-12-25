<?php

return [
    'title' => 'Gestion des administrateurs',

    'header' => [
        'title' => 'Administrateurs',
        'new' => 'Nouvel administrateur',
    ],

    'table' => [
        'name' => 'Nom',
        'email' => 'Email',
        'role' => 'Rôle',
        'actions' => 'Actions',
        'empty' => 'Aucun administrateur trouvé',
    ],

    'roles' => [
        'super' => 'Super Admin',
        'admin' => 'Admin',
    ],

    'actions' => [
        'edit' => 'Modifier',
        'delete' => 'Supprimer',
        'confirm' => 'Supprimer cet administrateur ?',
    ],

    'success' => 'Opération réussie',



// create
    'create' => [
        'title' => 'Créer un administrateur',
        'header' => 'Nouvel administrateur',

        'fields' => [
            'name' => 'Nom',
            'email' => 'Email',
            'password' => 'Mot de passe',
            'password_confirm' => 'Confirmation',
        ],

        'access' => [
            'title' => 'Niveau d’accès',
            'admin' => 'Administrateur',
            'principal' => 'Administrateur Principal',
        ],

        'actions' => [
            'cancel' => 'Annuler',
            'save' => 'Enregistrer',
        ],
    ],


//edit

    'edit' => [
        'title' => 'Modifier administrateur',
        'header' => 'Modification de l’administrateur',

        'fields' => [
            'name' => 'Nom complet',
            'email' => 'Adresse email',
            'password' => 'Nouveau mot de passe',
            'password_hint' => 'Laisser vide pour conserver le mot de passe actuel',
            'role' => 'Rôle & privilèges',
        ],

        'roles' => [
            'admin' => 'Administrateur',
            'principal' => 'Administrateur Principal',
            'super' => 'Super Administrateur',
        ],

        'actions' => [
            'cancel' => 'Annuler',
            'update' => 'Mettre à jour',
        ],
    ],
    
//messages
    'success' => [
        'created' => 'Administrateur créé avec succès.',
        'updated' => 'Administrateur mis à jour avec succès.',
        'deleted' => 'Administrateur supprimé avec succès.',
    ],

    'errors' => [
        'cannot_remove_last_super' => 'Impossible de retirer le dernier Super Administrateur.',
        'cannot_delete_last_super' => 'Impossible de supprimer le dernier Super Administrateur.',
        'cannot_delete_self' => 'Vous ne pouvez pas supprimer votre propre compte.',
        'forbidden' => 'Accès non autorisé.',
    ],
];