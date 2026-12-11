<?php

/*
|--------------------------------------------------------------------------
| Database Seeding
|--------------------------------------------------------------------------
|
| Production installs should seed only the permission registry and the
| configured bootstrap super admin. Demo business data is opt-in for local
| development and tests through the SEED_DEMO_DATA environment variable.
|
*/

return [

    'demo_data' => env('SEED_DEMO_DATA', false),

];
