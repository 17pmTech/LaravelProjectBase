<?php

namespace Database\Seeders\Shared;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class SuperAdminSeeder extends Seeder
{
    /**
     * Seed the protected super admin access for existing super admin users.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $guard = config('auth.defaults.guard', 'web');

        Role::query()->firstOrCreate([
            'name' => User::SUPER_ADMIN_ROLE,
            'guard_name' => $guard,
        ]);

        $user = User::query()->firstOrCreate(
            ['username' => config('super_admin.username')],
            [
                'name' => config('super_admin.name'),
                'email' => config('super_admin.email'),
                'mobile' => config('super_admin.mobile'),
                'password' => config('super_admin.password'),
                'pin' => config('super_admin.pin'),
                'user_type' => 'super_admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        if (! $user->is_active) {
            $user->forceFill(['is_active' => true])->saveQuietly();
        }

        if ($user->user_type !== 'super_admin') {
            $user->forceFill(['user_type' => 'super_admin'])->saveQuietly();
        }

        if (! $user->hasRole(User::SUPER_ADMIN_ROLE)) {
            $user->assignRole(User::SUPER_ADMIN_ROLE);
        }

        User::query()
            ->where('user_type', 'super_admin')
            ->get()
            ->each(function (User $user): void {
                if (! $user->hasRole(User::SUPER_ADMIN_ROLE)) {
                    $user->assignRole(User::SUPER_ADMIN_ROLE);
                }
            });

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
