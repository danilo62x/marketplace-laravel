@props(['product'])
@php($p = $product)
@php($image = \App\Support\MkData::productImages($p['photo'], 1)[0])
@php($pct = (!empty($p['priceOld']) && $p['priceOld'] > $p['price']) ? (int) round((($p['priceOld'] - $p['price']) / $p['priceOld']) * 100) : 0)
@php($store = \App\Support\MkData::storeById($p['storeId']))
<div class="surface-card group flex h-full flex-col overflow-hidden rounded-2xl border transition hover:shadow-theme-md"
    x-data="{ product: @js([
        'productId' => $p['id'], 'storeId' => $p['storeId'], 'storeName' => $store['name'] ?? '',
        'slug' => $p['slug'], 'name' => $p['name'], 'price' => $p['price'], 'photo' => $p['photo'], 'stock' => $p['stock'],
    ]) }">
    <a href="{{ route('product', $p['slug']) }}" class="relative block aspect-square overflow-hidden bg-gray-100 dark:bg-gray-800">
        <img src="{{ $image }}" alt="{{ $p['name'] }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
        <div class="absolute left-3 top-3 flex flex-col gap-1.5">
            @if ($pct > 0)
                <span class="rounded-full bg-error-500 px-2.5 py-1 text-xs font-semibold text-white">-{{ $pct }}%</span>
            @endif
            @if (!empty($p['isNew']))
                <span class="rounded-full bg-success-500 px-2.5 py-1 text-xs font-semibold text-white" x-text="$t('common.new')"></span>
            @endif
        </div>
        @if ($p['stock'] <= 0)
            <div class="absolute inset-0 flex items-center justify-center bg-white/60 dark:bg-gray-900/60">
                <span class="rounded-full bg-gray-900/80 px-3 py-1 text-xs font-semibold text-white" x-text="$t('product.outOfStock')"></span>
            </div>
        @endif
    </a>
    <div class="flex flex-1 flex-col p-4">
        <a href="{{ route('store', $store['slug'] ?? '#') }}" class="text-xs font-medium uppercase tracking-wide text-muted transition hover:text-brand-600">{{ $store['name'] ?? '' }}</a>
        <a href="{{ route('product', $p['slug']) }}" class="mt-1 line-clamp-2 text-sm font-semibold text-heading transition group-hover:text-brand-600">{{ $p['name'] }}</a>
        <div class="mt-2">
            <x-mk.rating-stars :rating="$p['rating']" :count="$p['reviewsCount']" :size="13" />
        </div>
        <div class="mt-3 flex flex-wrap items-baseline gap-2">
            <span class="text-base font-bold text-heading" x-text="$currency({{ $p['price'] }})"></span>
            @if (!empty($p['priceOld']))
                <span class="text-sm text-muted line-through" x-text="$currency({{ $p['priceOld'] }})"></span>
            @endif
        </div>
        <button type="button"
            @click="$store.cart.addItem(product, 1); $store.ui.notifySuccess($t('product.addedToCart'))"
            @if ($p['stock'] <= 0) disabled @endif
            class="mt-3 flex h-10 items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600 disabled:cursor-not-allowed disabled:opacity-50">
            <x-icon name="cart" :size="16" />
            <span x-text="{{ $p['stock'] <= 0 ? '$t(\'product.outOfStock\')' : '$t(\'product.addToCart\')' }}"></span>
        </button>
    </div>
</div>
