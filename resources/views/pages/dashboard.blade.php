<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        <div class="space-y-1">
            <flux:heading size="xl" level="1">{{ __('Dashboard') }}</flux:heading>
            <flux:text>{{ __('You are signed in. This workspace is ready for the new Dispatch One setup.') }}</flux:text>
        </div>

        <flux:card class="space-y-2">
            <flux:heading size="lg">{{ __('Welcome') }}</flux:heading>
            <flux:text>{{ __('Authentication is active. We can now rebuild the app cleanly from this base.') }}</flux:text>
        </flux:card>
    </div>
</x-layouts::app>