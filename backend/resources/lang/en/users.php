<?php

return [

    'index' => [
        'title'  => 'User Management',
        'header' => 'User Management',
    ],

    'fields' => [
        'name'  => 'Name',
        'email' => 'Email',
        'role'  => 'Role',
    ],

    'roles' => [
        'super_admin'     => 'Super Administrator',
        'principal_admin' => 'Principal Administrator',
        'admin'           => 'Administrator',
        'client'          => 'Client',
    ],


//index
    'title' => 'User Management',
    'subtitle' => 'Manage, search and maintain user accounts',
    'search_placeholder' => 'Search by name or email...',
    'add' => 'Add user',
    'total' => 'Total users',
    'name' => 'Name',
    'email' => 'Email',
    'role' => 'Role',
    'created_at' => 'Created at',
    'actions' => 'Actions',
    'empty' => 'No users found',

    // show

    'details_title' => 'Details of :name',
    'details_heading' => 'User details',
    'details_subtitle' => 'Complete user account information',

    'back' => 'Back to list',

    'id' => 'Unique ID',
    'email' => 'Email address',
    'created_at' => 'Account created on',
    'updated_at' => 'Last updated',

    'edit' => 'Edit account',

    // edit

    'edit_title' => 'Edit :name',
    'edit_heading' => 'Edit user account',
    'edit_subtitle' => 'Update user account information',

    'cancel' => 'Cancel and return',

    'name' => 'Full name',
    'email' => 'Email address',

    'password_section' => 'Account security',
    'password_hint' => 'Leave empty to keep the current password.',
    'new_password' => 'New password',
    'password_confirmation' => 'Confirm password',

    'save' => 'Save changes',

/*
    |--------------------------------------------------------------------------
    | Create User
    |--------------------------------------------------------------------------
    */
'create' => [
        'title' => 'Create a New User',
        'subtitle' => 'Add a user and define their access permissions',
    ],

    'fields' => [
        'name' => 'Full Name',
        'email' => 'Email Address',
        'password' => 'Password',
        'password_confirmation' => 'Password Confirmation',
    ],

    'placeholders' => [
        'name' => 'e.g. Sokhna Bacar Diagne',
        'email' => 'user@example.com',
        'password' => 'Minimum 8 characters',
        'password_confirmation' => 'Confirm the password',
    ],

    'actions' => [
        'save' => 'Save User',
        'back' => 'Back to list',
        'view' => 'View',
        'edit' => 'Edit',
        'delete' => 'Delete',
        'label' => 'Labels'
    ],
    /*
    |--------------------------------------------------------------------------
    | Messages
    |--------------------------------------------------------------------------
    */

    'messages' => [
        'created' => 'User successfully created.',
        'updated' => 'User successfully updated.',
        'deleted' => 'User successfully deleted.',
        'error' => 'An error occurred. Please try again.',
    ],

    //messages
    'messages' => [
        'created'          => 'User successfully created.',
        'updated'          => 'User :name successfully updated.',
        'deleted'          => 'User :name successfully deleted.',
        'delete_self'      => 'You cannot delete your own account.',
        'delete_forbidden' => 'Only the main admin can delete another main admin.',
        'forbidden'        => 'Access denied.',
    ],
    'actions_label' => 'Actions',

    'view'   => 'View',
    'edit'   => 'Edit',
    'delete' => 'Delete',

    'confirm_delete' => 'Are you sure you want to delete this user?',
    'search_placeholder' => 'Search by name or email...',
    'no_results' => 'No users found.',
    'search' => 'Search',
    'add' => 'Add User',
    'total' => 'Total users',
    'name' => 'Name',
    'email' => 'Email',
    'role' => 'Role',
    'created_at' => 'Created at',
    'actions' => 'Actions',
    'empty' => 'No users found.',
    'details_title' => 'Details of :name',
    'details_heading' => 'User details',
    'details_subtitle' => 'Complete user account information',
    'back' => 'Back to list',
    'id' => 'Unique ID',
    'email' => 'Email address',
    'clear' => 'Clear',
];
