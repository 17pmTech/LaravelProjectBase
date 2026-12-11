<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<meta name="application-name" content="{{ config('app.name', 'DispatchOne') }}">
<meta name="description" content="{{ __('Dispatch management platform') }}">
<meta name="theme-color" content="#2563EB">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="DispatchOne">
<meta name="msapplication-TileColor" content="#2563EB">
<meta name="msapplication-TileImage" content="/icons/icon-192.png">

<title>
    {{ filled($title ?? null)
        ? config('business.business_name', config('app.name', 'DispatchOne')).' | '.$title
        : config('business.business_name', config('app.name', 'DispatchOne'))
    }}
</title>

<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<link rel="apple-touch-icon" sizes="152x152" href="/icons/apple-touch-icon-152.png">
<link rel="apple-touch-icon" sizes="167x167" href="/icons/apple-touch-icon-167.png">
<link rel="apple-touch-icon" sizes="180x180" href="/icons/apple-touch-icon-180.png">
<link rel="manifest" href="/manifest.json">

@fonts

@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance