<?php

use App\Models\Master\Parties\Party;
use App\Models\User;
use Database\Seeders\Master\Parties\DemoPartySeeder;
use Database\Seeders\Shared\SuperAdminSeeder;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;

test('the super admin seeder sources the bootstrap identity from config', function () {
    Config::set([
        'super_admin.username' => 'configured-admin',
        'super_admin.name' => 'Configured Admin',
        'super_admin.email' => 'configured-admin@example.test',
        'super_admin.mobile' => '9000000001',
        'super_admin.password' => 'ConfiguredPass123!',
        'super_admin.pin' => '654321',
    ]);

    $this->seed(SuperAdminSeeder::class);

    $admin = User::query()->where('username', 'configured-admin')->firstOrFail();

    expect($admin->name)->toBe('Configured Admin')
        ->and($admin->email)->toBe('configured-admin@example.test')
        ->and($admin->mobile)->toBe('9000000001')
        ->and($admin->user_type)->toBe('super_admin')
        ->and($admin->is_active)->toBeTrue()
        ->and($admin->hasRole(User::SUPER_ADMIN_ROLE))->toBeTrue()
        ->and(Hash::check('ConfiguredPass123!', $admin->password))->toBeTrue()
        ->and(Hash::check('654321', $admin->pin))->toBeTrue();

    expect(User::query()->where('username', 'gkssa')->exists())->toBeFalse();
});

test('the super admin seeder repairs an existing configured admin without replacing credentials', function () {
    Config::set([
        'super_admin.username' => 'configured-admin',
        'super_admin.password' => 'SeederPassword123!',
        'super_admin.pin' => '654321',
    ]);

    $existing = User::factory()->create([
        'username' => 'configured-admin',
        'password' => Hash::make('OriginalPassword123!'),
        'pin' => Hash::make('123456'),
        'user_type' => 'dispatch',
        'is_active' => false,
    ]);

    $this->seed(SuperAdminSeeder::class);

    $existing->refresh();

    expect($existing->is_active)->toBeTrue()
        ->and($existing->user_type)->toBe('super_admin')
        ->and($existing->hasRole(User::SUPER_ADMIN_ROLE))->toBeTrue()
        ->and(Hash::check('OriginalPassword123!', $existing->password))->toBeTrue()
        ->and(Hash::check('123456', $existing->pin))->toBeTrue();
});

test('demo seeders attribute records to the configured super admin', function () {
    Config::set('super_admin.username', 'configured-admin');

    $this->seed(SuperAdminSeeder::class);
    $this->seed(DemoPartySeeder::class);

    $adminId = User::query()->where('username', 'configured-admin')->value('id');

    expect(Party::query()->whereNotNull('created_by')->distinct()->pluck('created_by')->all())->toBe([$adminId]);
});
