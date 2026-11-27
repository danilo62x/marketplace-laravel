{{-- Shared <head> contents + window.MK bootstrap for all layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' — ' : '' }}Marketplace — Multi-loja</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Canonical mock data shared with the Alpine stores (mirrors marketplace/react src/data + stores).
    window.MK = {
        stores: @json(\App\Support\MkData::stores()),
        categories: @json(\App\Support\MkData::categories()),
        products: @json(\App\Support\MkData::products()),
        orders: @json(\App\Support\MkData::orders()),
        reviews: @json(\App\Support\MkData::reviews()),
        payouts: @json(\App\Support\MkData::payouts()),
        priceBounds: @json(\App\Support\MkData::priceBounds()),
        salesSeries: @json(\App\Support\MkData::salesSeries()),
        user: @json(session('user')),
    };
</script>
@stack('head')
