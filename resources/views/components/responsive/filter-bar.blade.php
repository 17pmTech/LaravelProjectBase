@props([
    'searchClass' => 'w-full',
    'filtersClass' => 'grid grid-cols-1 gap-3 sm:grid-cols-2',
])

<div {{ $attributes }} x-data="{ mobileFiltersOpen: false }">
    @if (isset($search) && $search->isNotEmpty())
        <div class="{{ $searchClass }}">
            {{ $search }}
        </div>
    @endif

    <x-responsive.filter-toggle />

    <x-responsive.filter-group class="{{ $filtersClass }}">
        {{ $slot }}
    </x-responsive.filter-group>
</div>
