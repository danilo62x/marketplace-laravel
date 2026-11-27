@props(['store'])
@php($s = $store)
<a href="{{ route('store', $s['slug']) }}"
    class="surface-card group flex flex-col overflow-hidden rounded-2xl border transition hover:shadow-theme-md">
    <div class="relative h-28 overflow-hidden bg-gray-100 dark:bg-gray-800">
        <img src="{{ $s['banner'] }}" alt="{{ $s['name'] }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
    </div>
    <div class="relative flex flex-1 flex-col px-5 pb-5">
        <img src="{{ $s['logo'] }}" alt="{{ $s['name'] }}"
            class="-mt-8 h-16 w-16 rounded-2xl border-4 border-white object-cover shadow-theme-sm dark:border-gray-dark" />
        <h3 class="mt-3 text-base font-semibold text-heading transition group-hover:text-brand-600">{{ $s['name'] }}</h3>
        <p class="mt-0.5 line-clamp-1 text-sm text-muted">{{ $s['tagline'] }}</p>
        <div class="mt-3 flex items-center justify-between">
            <x-mk.rating-stars :rating="$s['rating']" :size="14" />
            <span class="text-xs font-medium text-muted" x-text="$t('store.productsCount', { count: {{ $s['productCount'] }} })"></span>
        </div>
    </div>
</a>
