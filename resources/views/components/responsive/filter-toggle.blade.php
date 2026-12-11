<button
    type="button"
    data-mobile-filter-toggle
    x-on:click="mobileFiltersOpen = !mobileFiltersOpen"
    x-text="mobileFiltersOpen ? 'Hide Filters' : 'Show More Filters'"
    class="self-start text-[11px] font-medium text-zinc-600 underline decoration-zinc-300 underline-offset-2 hover:text-zinc-900 dark:text-zinc-300 dark:decoration-zinc-600 dark:hover:text-white md:hidden"
>
    {{ __('Show More Filters') }}
</button>
