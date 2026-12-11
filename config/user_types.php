<?php

return [

    /*
    |--------------------------------------------------------------------------
    | User Types
    |--------------------------------------------------------------------------
    |
    | Add or remove roles here. The keys are stored in the users.user_type
    | column and the values are shown throughout the application.
    |
    */

    'options' => [
        'super_admin' => 'Super Admin',
        'admin' => 'Owner / Admin',
        'dispatch' => 'Dispatch Manager',
        'sales_agent' => 'Sales Agent',
        'accountant' => 'Accountant',
    ],

    /*
    |--------------------------------------------------------------------------
    | Default User Type
    |--------------------------------------------------------------------------
    |
    | Newly created users will use this type unless another one is chosen.
    |
    */

    'default' => 'dispatch',

];