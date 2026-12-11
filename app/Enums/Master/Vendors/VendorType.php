<?php

namespace App\Enums\Master\Vendors;

enum VendorType: string
{
    case Plant = 'plant';
    case Distributor = 'distributor';
    case Aggregator = 'aggregator';

    /**
     * Get the display label for the vendor type.
     */
    public function label(): string
    {
        return match ($this) {
            self::Plant => __('Plant'),
            self::Distributor => __('Distributor'),
            self::Aggregator => __('Aggregator'),
        };
    }

    /**
     * Get the Flux badge color for the vendor type.
     */
    public function color(): string
    {
        return match ($this) {
            self::Plant => 'blue',
            self::Distributor => 'amber',
            self::Aggregator => 'violet',
        };
    }

    /**
     * Get the text color for the vendor type.
     */
    public function textColor(): string
    {
        return match ($this) {
            self::Plant => 'text-blue-600 dark:text-blue-400',
            self::Distributor => 'text-amber-600 dark:text-amber-400',
            self::Aggregator => 'text-violet-600 dark:text-violet-400',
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
