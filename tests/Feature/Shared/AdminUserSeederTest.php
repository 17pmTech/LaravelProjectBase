<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\Shared\AdminUserSeeder;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;

test('the admin seeder creates a hashed demo admin with the admin role', function () {
    Config::set([
        'admin.username' => 'demo-admin',
        'admin.name' => 'Demo Admin',
        'admin.email' => 'demo-admin@example.test',
        'admin.mobile' => '9000000098',
        'admin.password' => 'AdminPass123!',
        'admin.pin' => '654321',
    ]);

    $this->seed(AdminUserSeeder::class);

    $admin = User::query()->where('username', 'demo-admin')->firstOrFail();

    expect($admin->name)->toBe('Demo Admin')
        ->and($admin->user_type)->toBe('admin')
        ->and($admin->is_active)->toBeTrue()
        ->and($admin->hasRole('Admin'))->toBeTrue()
        ->and($admin->can('agents.view'))->toBeTrue()
        ->and($admin->can('orders.create'))->toBeTrue()
        ->and(Hash::check('AdminPass123!', $admin->password))->toBeTrue()
        ->and($admin->password)->not->toBe('AdminPass123!')
        ->and(Hash::check('654321', $admin->pin))->toBeTrue();
});

test('the demo seed creates both the super admin and the admin', function () {
    Config::set('seeding.demo_data', true);

    $this->seed(DatabaseSeeder::class);

    expect(User::query()->where('user_type', 'super_admin')->count())->toBe(1)
        ->and(User::query()->where('user_type', 'admin')->count())->toBe(1)
        ->and(User::query()->where('username', config('admin.username'))->exists())->toBeTrue();
});
