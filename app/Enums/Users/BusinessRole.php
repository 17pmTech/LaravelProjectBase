<?php

namespace App\Enums\Users;

enum BusinessRole: string
{
    case Owner = 'owner';
    case Admin = 'admin';
    case DispatchManager = 'dispatch_manager';
    case SalesAgent = 'sales_agent';

    public function label(): string
    {
        return match ($this) {
            self::Owner => 'Owner',
            self::Admin => 'Admin',
            self::DispatchManager => 'Dispatch Manager',
            self::SalesAgent => 'Sales Agent',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Owner => 'violet',
            self::Admin => 'blue',
            self::DispatchManager => 'amber',
            self::SalesAgent => 'emerald',
        };
    }

    public function isPrivileged(): bool
    {
        return in_array($this, [self::Owner, self::Admin], true);
    }
}