<?php

/*
|--------------------------------------------------------------------------
| Bootstrap Super Admin
|--------------------------------------------------------------------------
|
| Credentials used only when SuperAdminSeeder creates the first protected
| administrator on a fresh database. Set these through SUPER_ADMIN_*
| environment variables for each deployment; the defaults below are
| deliberately obvious local-development placeholders.
|
*/

return [

    'username' => env('SUPER_ADMIN_USERNAME', 'admin'),

    'name' => env('SUPER_ADMIN_NAME', 'Super Admin'),

    'email' => env('SUPER_ADMIN_EMAIL', 'admin@example.com'),

    'mobile' => env('SUPER_ADMIN_MOBILE', '9999999999'),

    'password' => env('SUPER_ADMIN_PASSWORD', 'ChangeMe123!'),

    'pin' => env('SUPER_ADMIN_PIN', '123456'),

];
