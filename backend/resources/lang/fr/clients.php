<?php

return [
    'title' => 'Gestion des clients',
    'subtitle' => 'Gérez, recherchez et modifiez les comptes de clients de votre application.',

    'actions' => [
        'add' => 'Ajouter un client',
        'search' => 'Rechercher',
        'clear' => 'Effacer',
        'view' => 'Voir les détails',
        'edit' => 'Modifier le client',
        'delete' => 'Supprimer le client',
        'confirm_delete' => 'Êtes-vous sûr de vouloir supprimer ce client ? Cette action est irréversible.',
    ],

    'fields' => [
        'avatar' => 'Avatar',
        'name' => 'Nom',
        'email' => 'Email',
        'identity' => 'Pièce d\'identité ou numéro de permis',
        'actions' => 'Actions',
        'creator' => 'Créé par',
    ],

    'messages' => [
        'success' => 'Opération effectuée avec succès.',
        'empty' => 'Aucun client trouvé.',
        'empty_search' => 'Aucun client trouvé pour la recherche : :term',
        'search_placeholder' => 'Rechercher par nom, email ou pièce d\'identité...',
    ],


    // messages
    'messages' => [
        'success' => 'Opération effectuée avec succès.',
        'added_success' => 'Le client :name a été ajouté avec succès.',
        'updated_success' => 'Les informations du client ont été mises à jour avec succès.',
        'deleted_success' => 'Le client :name a été supprimé.',
        'not_available' => 'Non disponible',
        'search_placeholder' => 'Rechercher par nom, email ou pièce d\'identité...',
        'empty' => 'Aucun client enregistré.',
        'empty_search' => 'Aucun résultat trouvé pour ":term".',
        'form_error' => 'Veuillez corriger les erreurs suivantes :',
    ],

    // Erreurs d’accès
    'access_denied_list' => 'Accès non autorisé. Seuls les administrateurs peuvent voir la liste des clients.',
    'access_denied_create' => 'Accès non autorisé. Seuls les administrateurs peuvent créer des clients.',
    'access_denied_delete' => 'Accès non autorisé. Seuls les administrateurs peuvent supprimer des clients.',

    'updated_success' => 'Les informations du client ont été mises à jour avec succès.',

];
