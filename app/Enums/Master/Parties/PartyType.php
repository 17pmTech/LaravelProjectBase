<?php

namespace App\Enums\Master\Parties;

enum PartyType: string
{
    case Customer = 'customer';
    case Supplier = 'supplier';
    case Both = 'both';

    /**
     * Get the display label for the party type.
     */
    public function label(): string
    {
        return match ($this) {
            self::Customer => __('Customer'),
            self::Supplier => __('Supplier'),
            self::Both => __('Customer & Supplier'),
        };
    }

    /**
     * Get the Flux badge color for the party type.
     */
    public function color(): string
    {
        return match ($this) {
            self::Customer => 'blue',
            self::Supplier => 'amber',
            self::Both => 'violet',
        };
    }

    /**
     * Get the text color for the party type.
     */
    public function textColor(): string
    {
        return match ($this) {
            self::Customer => 'text-blue-600 dark:text-blue-400',
            self::Supplier => 'text-amber-600 dark:text-amber-400',
            self::Both => 'text-violet-600 dark:text-violet-400',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $type): array => [$type->value => $type->label()])
            ->all();
    }
}
