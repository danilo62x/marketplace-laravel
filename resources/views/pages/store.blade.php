<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($s = $store)
    {{-- Cover --}}
    <section class="relative h-48 overflow-hidden bg-gray-100 dark:bg-gray-800 sm:h-64">
        <img src="{{ $s['banner'] }}" alt="{{ $s['name'] }}" class="h-full w-full object-cover" />
        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
    </section>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="-mt-12 flex flex-col gap-4 sm:flex-row sm:items-end">
            <img src="{{ $s['logo'] }}" alt="{{ $s['name'] }}" class="h-24 w-24 rounded-3xl border-4 border-white object-cover shadow-theme-md dark:border-gray-dark" />
            <div class="flex-1 pb-1">
                <h1 class="text-2xl font-bold text-heading">{{ $s['name'] }}</h1>
                <p class="mt-1 text-sm text-muted">{{ $s['tagline'] }}</p>
            </div>
            <div class="flex items-center gap-4 pb-2">
                <div class="text-center">
                    <x-mk.rating-stars :rating="$s['rating']" :size="16" />
                    <p class="mt-1 text-xs text-muted">{{ $s['reviewsCount'] }} <span x-text="$t('product.reviews')"></span></p>
                </div>
                <div class="text-center">
                    <p class="text-lg font-bold text-heading">{{ $s['productCount'] }}</p>
                    <p class="text-xs text-muted" x-text="$t('appNav.myProducts')"></p>
                </div>
            </div>
        </div>

        <p class="mt-6 max-w-3xl text-sm leading-relaxed text-muted">{{ $s['description'] }}</p>
        <div class="mt-2 flex items-center gap-1.5 text-sm text-muted">
            <x-icon name="map-pin" :size="15" /> {{ $s['location'] }}
        </div>

        {{-- Products --}}
        <section class="mt-10 pb-14">
            <h2 class="text-xl font-bold text-heading" x-text="$t('store.products')"></h2>
            @if (count($products) === 0)
                <x-mk.empty-state icon="package" titleKey="store.noProductsTitle" descKey="store.noProductsDesc" class="mt-5" />
            @else
                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($products as $p)
                        <x-mk.product-card :product="$p" />
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-layout.public>
