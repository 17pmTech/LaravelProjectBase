@props([
    'openClass' => 'max-md:!block',
])

<div
    data-mobile-filter-group
    {{ $attributes->class('max-md:hidden') }}
    x-bind:class="mobileFiltersOpen ? '{{ $openClass }}' : ''"
>
    {{ $slot }}
</div>
