@props([
    'variant' => 'menu',
])

@if ($variant === 'menu')
    <flux:menu.separator data-pwa-install-separator class="hidden" />
    <flux:menu.item as="button" type="button" data-pwa-install class="hidden">
        {{ __('Install DispatchOne') }}
    </flux:menu.item>
    <flux:menu.item as="button" type="button" data-pwa-ios-instructions class="hidden">
        {{ __('Add to Home Screen') }}
    </flux:menu.item>
@else
    <flux:button size="sm" variant="ghost" type="button" data-pwa-install class="hidden">
        {{ __('Install DispatchOne') }}
    </flux:button>
    <flux:button size="sm" variant="ghost" type="button" data-pwa-ios-instructions class="hidden">
        {{ __('Add to Home Screen') }}
    </flux:button>
@endif
