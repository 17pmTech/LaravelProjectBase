@props([
    'headerClass' => 'flex items-start justify-between gap-2 border-b border-zinc-100 px-3 py-2.5 dark:border-zinc-800 sm:gap-3 sm:px-4 sm:py-3',
    'bodyClass' => 'grid grid-cols-2 gap-x-3 gap-y-2 px-3 py-2.5 text-xs sm:gap-x-4 sm:gap-y-2.5 sm:px-4 sm:py-3 sm:text-[13px]',
    'footerClass' => 'flex flex-wrap items-center justify-end gap-1.5 border-t border-zinc-100 bg-zinc-50/60 px-3 py-2 dark:border-zinc-800 dark:bg-zinc-900/60 sm:gap-2 sm:px-4 sm:py-2.5',
])

<div
    data-mobile-record-card
    {{ $attributes->class('overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-xs dark:border-zinc-800 dark:bg-zinc-900') }}
>
    @if (isset($header) && $header->isNotEmpty())
        <div class="{{ $headerClass }}">
            {{ $header }}
        </div>
    @endif

    <div class="{{ $bodyClass }}">
        {{ $slot }}
    </div>

    @if (isset($footer) && $footer->isNotEmpty())
        <div class="{{ $footerClass }}">
            {{ $footer }}
        </div>
    @endif
</div>
