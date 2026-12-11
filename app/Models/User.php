<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property int $id
 * @property string $name
 * @property string|null $username
 * @property string|null $mobile
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $pin
 * @property string $user_type
 * @property bool $is_active
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'username', 'mobile', 'email', 'password', 'pin', 'user_type', 'is_active'])]
#[Hidden(['password', 'pin', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail, PasskeyUser
{
    public const SUPER_ADMIN_ROLE = 'Super Admin';

    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'pin' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }

    public function isSuperAdmin(): bool
    {
        if ($this->user_type === 'super_admin') {
            return true;
        }

        try {
            return $this->hasRole(self::SUPER_ADMIN_ROLE);
        } catch (\Throwable) {
            return false;
        }
    }

    public function isClientAdmin(): bool
    {
        return $this->user_type === 'admin';
    }

    public function scopeSuperAdmins(Builder $query): Builder
    {
        return $query->where(function (Builder $query): void {
            $query->where('user_type', 'super_admin')
                ->orWhereHas('roles', function (Builder $query): void {
                    $query->where('name', self::SUPER_ADMIN_ROLE);
                });
        });
    }

    public static function superAdminCount(): int
    {
        return static::query()->superAdmins()->count();
    }

    public static function activeSuperAdminCount(): int
    {
        return static::query()->superAdmins()->where('is_active', true)->count();
    }

    protected static function booted(): void
    {
        static::deleting(function (User $user): void {
            if ($user->isSuperAdmin()) {
                throw ValidationException::withMessages([
                    'user' => __('Super admin accounts cannot be deleted.'),
                ]);
            }
        });

        static::updating(function (User $user): void {
            $originalUserType = $user->getOriginal('user_type');
            $wasSuperAdmin = $originalUserType === 'super_admin';

            if ($wasSuperAdmin && $user->user_type !== 'super_admin') {
                $user->user_type = 'super_admin';
            }

            if ($user->isSuperAdmin() && $user->is_active === false) {
                $user->is_active = true;
            }
        });
    }

    public function userTypeLabel(): string
    {
        return self::userTypeOptions()[$this->user_type] ?? Str::headline($this->user_type);
    }

    public function userTypeColor(): string
    {
        return match ($this->user_type) {
            'super_admin' => 'violet',
            'admin' => 'blue',
            'dispatch' => 'amber',
            'accountant' => 'green',
            default => 'zinc',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function userTypeOptions(): array
    {
        return config('user_types.options', []);
    }
}