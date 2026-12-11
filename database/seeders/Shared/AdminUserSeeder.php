<?php

namespace Database\Seeders\Shared;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $guard = config('auth.defaults.guard', 'web');
        $role = Role::query()->firstOrCreate([
            'name' => 'Admin',
            'guard_name' => $guard,
        ]);

        $permissions = Permission::query()->where('guard_name', $guard)->get();
        $role->syncPermissions($permissions);

        $user = User::query()->firstOrCreate(
            ['username' => config('admin.username')],
            [
                'name' => config('admin.name'),
                'email' => config('admin.email'),
                'mobile' => config('admin.mobile'),
                'password' => config('admin.password'),
                'pin' => config('admin.pin'),
                'user_type' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        if (! $user->is_active) {
            $user->forceFill(['is_active' => true])->saveQuietly();
        }

        if (! $user->hasRole($role)) {
            $user->assignRole($role);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}