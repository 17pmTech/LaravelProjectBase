<x-layouts::auth :title="__('Log in')">
    <div
        class="flex flex-col gap-5"
        x-data="{
            credentialType: @js(old('credential_type', 'password')),
        }"
    >
        <!-- Header with subtle badge -->
        <div class="space-y-1.5">
            <div class="flex items-center justify-between gap-2">
                <flux:heading size="lg">{{ __('Workspace sign in') }}</flux:heading>
                <flux:badge size="sm" color="zinc" inset="top bottom">
                    {{ __('SSO / Local') }}
                </flux:badge>
            </div>
            <flux:text class="text-sm">
                {{ __('Authenticate with your registered mobile number or username.') }}
            </flux:text>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-4" novalidate>
            @csrf

            <!-- Mode Switcher Bar -->
            <div class="rounded-lg border border-zinc-200 bg-zinc-50/80 p-1 dark:border-zinc-800 dark:bg-zinc-900/60">
                <flux:radio.group
                    name="credential_type"
                    variant="segmented"
                    class="w-full"
                    x-model="credentialType"
                >
                    <flux:radio value="password" :label="__('Password')" class="flex-1" />
                    <flux:radio value="pin" :label="__('6-Digit PIN')" class="flex-1" />
                </flux:radio.group>
            </div>

            <!-- Two-column credential grid on sm+ screens -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <!-- Identifier -->
                <flux:field>
                    <flux:label>{{ __('Mobile / Username') }}</flux:label>
                    <flux:input
                        name="mobile"
                        :value="old('mobile')"
                        type="text"
                        required
                        autofocus
                        autocomplete="username"
                        :placeholder="__('9876543210')"
                    />
                    <flux:error name="mobile" />
                </flux:field>

                <!-- Secret (Password or PIN) -->
                <flux:field>
                    <div class="flex items-center justify-between gap-1">
                        <flux:label
                            x-text="credentialType === 'pin' ? '{{ __('PIN Code') }}' : '{{ __('Password') }}'"
                        ></flux:label>

                        @if (Route::has('password.request'))
                            <flux:link
                                x-show="credentialType === 'password'"
                                class="text-xs"
                                :href="route('password.request')"
                                wire:navigate
                            >
                                {{ __('Forgot?') }}
                            </flux:link>
                        @endif
                    </div>

                    <flux:input
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        x-bind:inputmode="credentialType === 'pin' ? 'numeric' : 'text'"
                        x-bind:maxlength="credentialType === 'pin' ? '6' : null"
                        x-bind:placeholder="credentialType === 'pin' ? '••••••' : '••••••••'"
                        viewable
                    />
                    <flux:error name="password" />
                </flux:field>
            </div>

            <!-- Contextual hint for PIN mode -->
            <div
                x-show="credentialType === 'pin'"
                x-transition.opacity.duration.150ms
                class="flex items-center gap-2 rounded-md border border-amber-200/80 bg-amber-50/70 px-3 py-2 text-xs text-amber-900 dark:border-amber-900/50 dark:bg-amber-950/30 dark:text-amber-200"
            >
                <flux:icon.key class="size-4 shrink-0 text-amber-600 dark:text-amber-400" />
                <span>{{ __('Enter your 6-digit numeric PIN for quick terminal access.') }}</span>
            </div>

            <!-- Options & Submit Row -->
            <div class="flex flex-col gap-3 pt-1 sm:flex-row sm:items-center sm:justify-between">
                <flux:checkbox
                    name="remember"
                    :label="__('Trust this device')"
                    :checked="old('remember')"
                />

                <flux:button
                    variant="primary"
                    type="submit"
                    icon="arrow-right-end-on-rectangle"
                    icon-trailing
                    class="w-full sm:w-auto"
                    data-test="login-button"
                >
                    {{ __('Sign in') }}
                </flux:button>
            </div>
        </form>

        <!-- Footer strip -->
        <div class="border-t border-zinc-200 pt-3.5 text-xs text-zinc-500 dark:border-zinc-800 dark:text-zinc-400">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span>{{ __('Account provisioning via Super Admin') }}</span>
                <span class="font-mono text-[11px] text-zinc-400 dark:text-zinc-500">
                    {{ strtoupper(config('app.env')) }}
                </span>
            </div>
        </div>
    </div>
</x-layouts::auth>
