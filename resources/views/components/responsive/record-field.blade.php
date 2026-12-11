@props([
    'label' => null,
    'valueClass' => 'font-medium text-zinc-800 dark:text-zinc-200',
])

<div class="min-w-0">
    @if ($label !== null)
        <div class="text-[10px] leading-4 text-zinc-400 dark:text-zinc-500 sm:text-[11px]">
            {{ $label }}
        </div>
    @endif

    <div class="{{ $valueClass }}">
        {{ $slot }}
    </div>
</div>
