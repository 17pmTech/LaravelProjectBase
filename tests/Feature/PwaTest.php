<?php

use function Pest\Laravel\get;

test('the web app manifest is valid and uses DispatchOne product branding', function () {
    $manifestPath = public_path('manifest.webmanifest');

    $this->assertFileExists($manifestPath);

    $manifestContents = file_get_contents($manifestPath);
    $manifest = json_decode($manifestContents, true, 512, JSON_THROW_ON_ERROR);

    expect(file_get_contents(public_path('manifest.json')))->toBe($manifestContents)
        ->and(file_get_contents(public_path('site.webmanifest')))->toBe($manifestContents);

    expect($manifest)
        ->toBeArray()
        ->and($manifest['name'])->toBe('DispatchOne')
        ->and($manifest['short_name'])->toBe('DispatchOne')
        ->and($manifest['description'])->toBe('Business Management Platform for Steel Traders and Distributors')
        ->and($manifest['start_url'])->toBe('/')
        ->and($manifest['scope'])->toBe('/')
        ->and($manifest['display'])->toBe('standalone')
        ->and($manifest['orientation'])->toBe('any')
        ->and($manifest['theme_color'])->toBe('#2563EB')
        ->and($manifest['background_color'])->toBe('#0A0A0A');

    $purposes = array_column($manifest['icons'], 'purpose');

    expect($purposes)->toContain('any')
        ->and($purposes)->toContain('maskable');

    foreach ($manifest['icons'] as $icon) {
        if (! str_ends_with($icon['src'], '.png')) {
            continue;
        }

        $path = public_path(ltrim($icon['src'], '/'));

        $this->assertFileExists($path);

        [$width, $height] = getimagesize($path);
        [$expectedWidth, $expectedHeight] = explode('x', $icon['sizes']);

        expect($width)->toBe((int) $expectedWidth)
            ->and($height)->toBe((int) $expectedHeight);
    }
});

test('all PWA icon sizes exist with valid dimensions', function () {
    $icons = [
        'icons/icon-192.png' => [192, 192],
        'icons/icon-512.png' => [512, 512],
        'icons/icon-maskable-192.png' => [192, 192],
        'icons/icon-maskable-512.png' => [512, 512],
        'apple-touch-icon.png' => [180, 180],
        'icons/apple-touch-icon-152.png' => [152, 152],
        'icons/apple-touch-icon-167.png' => [167, 167],
        'icons/apple-touch-icon-180.png' => [180, 180],
    ];

    foreach ($icons as $file => [$expectedWidth, $expectedHeight]) {
        $path = public_path($file);

        $this->assertFileExists($path);

        [$width, $height] = getimagesize($path);

        expect($width)->toBe($expectedWidth, $file)
            ->and($height)->toBe($expectedHeight, $file);
    }
});

test('login and public party portal expose PWA metadata', function (string $uri) {
    get($uri)
        ->assertOk()
        ->assertSee('rel="manifest" href="/manifest.json"', false)
        ->assertSee('<meta name="theme-color" content="#2563EB">', false)
        ->assertSee('name="apple-mobile-web-app-capable" content="yes"', false)
        ->assertSee('rel="apple-touch-icon" sizes="180x180" href="/icons/apple-touch-icon-180.png"', false)
        ->assertSee('name="application-name" content="DispatchOne"', false);
})->with([
    'login page' => ['/login'],
    'party portal' => ['/party-portal'],
    'party order request' => ['/party-order-request'],
]);

test('the offline fallback is branded and describes the connection requirement', function () {
    $offlinePage = file_get_contents(public_path('offline.html'));

    expect($offlinePage)
        ->toContain('DispatchOne')
        ->toContain("You're currently offline.")
        ->toContain('Please check your internet connection to continue using DispatchOne.')
        ->toContain('Try Again')
        ->not->toContain('Notification.requestPermission');
});

test('the service worker only caches public static assets and has no notification code', function () {
    $worker = file_get_contents(public_path('service-worker.js'));

    expect($worker)
        ->toContain("request.method !== 'GET'")
        ->toContain("path.startsWith('/build/')")
        ->toContain("path.startsWith('/icons/')")
        ->toContain('isSameOriginNavigation(request)')
        ->toContain('navigationWithOfflineFallback(request)')
        ->toContain('cacheFirst(request)')
        ->not->toContain('pushManager')
        ->not->toContain('showNotification')
        ->not->toContain('Notification.requestPermission')
        ->not->toContain('livewire/update');

    $client = file_get_contents(resource_path('js/app.js'));

    expect($client)
        ->toContain("SERVICE_WORKER_URL = '/service-worker.js'")
        ->toContain('beforeinstallprompt')
        ->not->toContain('pushManager')
        ->not->toContain('showNotification')
        ->not->toContain('Notification.requestPermission');
});
