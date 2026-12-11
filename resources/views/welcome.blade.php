<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="application-name" content="{{ config('app.name', 'DispatchOne') }}">
        <meta name="description" content="{{ __('Dispatch management platform') }}">
        <meta name="theme-color" content="#2563EB">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="default">
        <meta name="apple-mobile-web-app-title" content="DispatchOne">
        <meta name="msapplication-TileColor" content="#2563EB">
        <meta name="msapplication-TileImage" content="/icons/icon-192.png">

        <title>{{ config('app.name', 'DispatchOne') }} | {{ __('Welcome') }}</title>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        <link rel="apple-touch-icon" sizes="152x152" href="/icons/apple-touch-icon-152.png">
        <link rel="apple-touch-icon" sizes="167x167" href="/icons/apple-touch-icon-167.png">
        <link rel="apple-touch-icon" sizes="180x180" href="/icons/apple-touch-icon-180.png">
        <link rel="manifest" href="/manifest.json">

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-white text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-100">
        <div class="flex min-h-screen flex-col items-center justify-center p-6">
            <main class="w-full max-w-md space-y-6 text-center">
                <div class="mx-auto flex size-16 items-center justify-center rounded-2xl bg-zinc-900 text-2xl font-semibold text-white dark:bg-white dark:text-zinc-900">
                    D
                </div>

                <div class="space-y-2">
                    <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">{{ __('Dispatch management, simplified.') }}</p>
                    <h1 class="text-3xl font-semibold tracking-tight">{{ config('app.name', 'DispatchOne') }}</h1>
                    <p class="text-sm text-zinc-600 dark:text-zinc-400">
                        {{ __('Sign in to manage your dispatch operations.') }}
                    </p>
                </div>

                <div class="flex items-center justify-center gap-3">
                    @auth
                        <a
                            href="{{ route('dashboard') }}"
                            class="inline-flex items-center rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-100"
                        >
                            {{ __('Go to dashboard') }}
                        </a>
                    @else
                        @if (Route::has('login'))
                            <a
                                href="{{ route('login') }}"
                                class="inline-flex items-center rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-100"
                            >
                                {{ __('Log in') }}
                            </a>
                        @endif
                    @endauth
                </div>
            </main>
        </div>
    </body>
</html>