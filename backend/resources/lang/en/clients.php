<?php

return [
    'title' => 'Client Management',
    'subtitle' => 'Manage, search and update your application clients.',

    'actions' => [
        'add' => 'Add Client',
        'search' => 'Search',
        'clear' => 'Clear',
        'view' => 'View details',
        'edit' => 'Edit client',
        'delete' => 'Delete client',
        'confirm_delete' => 'Are you sure you want to delete this client? This action cannot be undone.',
    ],

    'fields' => [
        'avatar' => 'Avatar',
        'name' => 'Name',
        'email' => 'Email',
        'identity' => 'ID card or driving license number',
        'actions' => 'Actions',
        'creator' => 'Created by',
    ],

    'messages' => [
        'success' => 'Operation completed successfully.',
        'empty' => 'No clients found.',
        'empty_search' => 'No clients found for: :term',
        'search_placeholder' => 'Search by name, email or ID...',
    ],

    // Flash messages
    'messages' => [
        'success' => 'Operation completed successfully.',
        'added_success' => 'Client :name has been added successfully.',
        'updated_success' => 'Client information has been updated successfully.',
        'deleted_success' => 'Client :name has been deleted.',
        'not_available' => 'Not available',
        'search_placeholder' => 'Search by name, email, or identity document...',
        'empty' => 'No clients found.',
        'empty_search' => 'No results found for ":term".',
        'form_error' => 'Please fix the following errors:',
    ],

    // Access errors
    'access_denied_list' => 'Access denied. Only administrators can view the client list.',
    'access_denied_create' => 'Access denied. Only administrators can create clients.',
    'access_denied_delete' => 'Access denied. Only administrators can delete clients.',

    'updated_success' => 'Client information has been updated successfully.',
];
