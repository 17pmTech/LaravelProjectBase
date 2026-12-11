<flux:modal name="pwa-ios-install" class="md:w-[28rem]">
    <div class="space-y-5">
        <div>
            <flux:heading size="lg">{{ __('Add DispatchOne to your Home Screen') }}</flux:heading>
            <flux:text class="mt-2 text-sm">
                {{ __('On iPhone and iPad, install DispatchOne from Safari.') }}
            </flux:text>
        </div>

        <ol class="list-decimal space-y-2 ps-5 text-sm text-zinc-600 dark:text-zinc-300">
            <li>{{ __('Open DispatchOne in Safari.') }}</li>
            <li>{{ __('Tap the Share button.') }}</li>
            <li>{{ __('Select Add to Home Screen.') }}</li>
            <li>{{ __('Confirm the installation.') }}</li>
        </ol>
    </div>
</flux:modal>
