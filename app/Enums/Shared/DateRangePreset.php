<?php

namespace App\Enums\Shared;

use Carbon\CarbonImmutable;

enum DateRangePreset: string
{
    case ThisMonth = 'this_month';
    case Quarterly = 'quarterly';
    case HalfYearly = 'half_yearly';
    case Yearly = 'yearly';
    case All = 'all';
    case Custom = 'custom';

    /**
     * Get the display label for the date range preset.
     */
    public function label(): string
    {
        return match ($this) {
            self::ThisMonth => __('This Month'),
            self::Quarterly => __('Quarterly'),
            self::HalfYearly => __('Half Yearly'),
            self::Yearly => __('Yearly'),
            self::All => __('All'),
            self::Custom => __('Custom'),
        };
    }

    /**
     * Resolve the preset into a rolling date range.
     *
     * @return array{0: string, 1: string}
     */
    public function resolve(?CarbonImmutable $today = null): array
    {
        $today ??= CarbonImmutable::now();

        return match ($this) {
            self::ThisMonth => [$today->subDays(30)->toDateString(), $today->toDateString()],
            self::Quarterly => [$today->subMonths(3)->toDateString(), $today->toDateString()],
            self::HalfYearly => [$today->subMonths(6)->toDateString(), $today->toDateString()],
            self::Yearly => [$today->subMonths(12)->toDateString(), $today->toDateString()],
            self::All, self::Custom => ['', ''],
        };
    }

    /**
     * Get the available preset options.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $preset): array => [$preset->value => $preset->label()])
            ->all();
    }
}
