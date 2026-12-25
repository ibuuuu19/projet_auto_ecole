<?php

return [
    'title' => 'Administrators management',

    'header' => [
        'title' => 'Administrators',
        'new' => 'New administrator',
    ],

    'table' => [
        'name' => 'Name',
        'email' => 'Email',
        'role' => 'Role',
        'actions' => 'Actions',
        'empty' => 'No administrator found',
    ],

    'roles' => [
        'super' => 'Super Admin',
        'admin' => 'Admin',
    ],

    'actions' => [
        'edit' => 'Edit',
        'delete' => 'Delete',
        'confirm' => 'Delete this administrator?',
    ],

    'success' => 'Operation successful',

//create
    'create' => [
        'title' => 'Create administrator',
        'header' => 'New administrator',

        'fields' => [
            'name' => 'Name',
            'email' => 'Email',
            'password' => 'Password',
            'password_confirm' => 'Confirmation',
        ],

        'access' => [
            'title' => 'Access level',
            'admin' => 'Administrator',
            'principal' => 'Principal Administrator',
        ],

        'actions' => [
            'cancel' => 'Cancel',
            'save' => 'Save',
        ],
    
    ],

//edit
    'edit' => [
        'title' => 'Edit administrator',
        'header' => 'Edit administrator',

        'fields' => [
            'name' => 'Full name',
            'email' => 'Email address',
            'password' => 'New password',
            'password_hint' => 'Leave empty to keep current password',
            'role' => 'Role & permissions',
        ],

        'roles' => [
            'admin' => 'Administrator',
            'principal' => 'Principal Administrator',
            'super' => 'Super Administrator',
        ],

        'actions' => [
            'cancel' => 'Cancel',
            'update' => 'Update',
        ],
    ],
// messages
    'success' => [
        'created' => 'Administrator successfully created.',
        'updated' => 'Administrator successfully updated.',
        'deleted' => 'Administrator successfully deleted.',
    ],

    'errors' => [
        'cannot_remove_last_super' => 'Cannot remove the last Super Administrator.',
        'cannot_delete_last_super' => 'Cannot delete the last Super Administrator.',
        'cannot_delete_self' => 'You cannot delete your own account.',
        'forbidden' => 'Unauthorized access.',
    ],
];