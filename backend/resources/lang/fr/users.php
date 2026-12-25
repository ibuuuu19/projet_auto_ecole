<?php

return [

    'index' => [
        'title'  => 'Gestion des utilisateurs',
        'header' => 'Gestion des utilisateurs',
    ],

    'fields' => [
        'name'  => 'Nom',
        'email' => 'Email',
        'role'  => 'Rôle',
    ],

    'roles' => [
        'super_admin'     => 'Super Administrateur',
        'principal_admin' => 'Administrateur Principal',
        'admin'           => 'Administrateur',
        'client'          => 'Client',
    ],

    

       //index
    'title' => 'Gestion des utilisateurs',
    'subtitle' => 'Administrez, recherchez et gérez les comptes utilisateurs',
    'search_placeholder' => 'Rechercher par nom ou email...',
    'add' => 'Ajouter un utilisateur',
    'total' => 'Total utilisateurs',
    'name' => 'Nom',
    
    'email' => 'Email',
    'role' => 'Rôle',
    'created_at' => 'Créé le',
    'actions' => 'Actions',
    'empty' => 'Aucun utilisateur trouvé',
    
    // show
    'details_title' => 'Détails de :name',
    'details_heading' => 'Détails de l’utilisateur',
    'details_subtitle' => 'Informations complètes du compte utilisateur',

    'back' => 'Retour à la liste',

    'id' => 'Identifiant unique',
    'email' => 'Adresse email',
    'created_at' => 'Compte créé le',
    'updated_at' => 'Dernière mise à jour',

    'edit' => 'Modifier ce compte',
     
    // edit

    'edit_title' => 'Modifier :name',
    'edit_heading' => 'Modification du compte',
    'edit_subtitle' => 'Mettre à jour les informations utilisateur',

    'cancel' => 'Annuler et revenir',

    'name' => 'Nom complet',
    'email' => 'Adresse email',

    'password_section' => 'Sécurité du compte',
    'password_hint' => 'Laissez vide pour conserver le mot de passe actuel.',
    'new_password' => 'Nouveau mot de passe',
    'password_confirmation' => 'Confirmation du mot de passe',

    'save' => 'Sauvegarder les modifications',

   // create
    'create' => [
        'title' => 'Créer un nouvel utilisateur',
        'subtitle' => 'Ajoutez un utilisateur et définissez ses accès',
    ],

    'fields' => [
        'name' => 'Nom complet',
        'email' => 'Adresse email',
        'password' => 'Mot de passe',
        'password_confirmation' => 'Confirmation du mot de passe',
    ],

    'placeholders' => [
        'name' => 'Ex : Sokhna Bacar Diagne',
        'email' => 'utilisateur@exemple.com',
        'password' => 'Minimum 8 caractères',
        'password_confirmation' => 'Confirmez le mot de passe',
    ],

    
    'actions' => [
        'save' => 'Enregistrer l’utilisateur',
        'back' => 'Retour à la liste',
        'view' => 'Voir details',
        'edit' => 'Modifier ce compte',
        'delete' => 'Supprimer ce compte',
        'label' => 'étiquette',
    ],

    'form_error' => 'Veuillez corriger les erreurs ci-dessous.',

// messages
    'messages' => [
        'created'          => 'Utilisateur créé avec succès.',
        'updated'          => 'Utilisateur :name mis à jour avec succès.',
        'deleted'          => 'Utilisateur :name supprimé avec succès.',
        'delete_self'      => 'Vous ne pouvez pas supprimer votre propre compte.',
        'delete_forbidden' => 'Seul l’administrateur principal peut supprimer un autre administrateur principal.',
        'forbidden'        => 'Accès interdit.',
    ],

    'actions_label' => 'Actions',

    'view' => 'Voir',
    'edit' => 'Modifier',
    'delete' => 'Supprimer',
    'confirm_delete' => 'Êtes-vous sûr de vouloir supprimer cet utilisateur ?',

    'search_placeholder' => 'Rechercher par nom ou email...',
    'no_results' => 'Aucun utilisateur trouvé.',
    'search' => 'Rechercher',
    'total' => 'Total utilisateurs',
    'add' => 'Ajouter un utilisateur',
    'index' => [
        'title' => 'Gestion des utilisateurs',
        'header' => 'Gestion des utilisateurs',
    ],
    'clear' => 'Effacer les filtres',
];
