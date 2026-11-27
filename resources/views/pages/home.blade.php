<x-layout.public :pageTitle="$pageTitle ?? null">
    {{-- Hero --}}
    <section class="relative overflow-hidden border-b border-themed bg-gradient-to-br from-brand-50 via-white to-brand-100 dark:from-gray-900 dark:via-gray-dark dark:to-gray-900">
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-24">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-500/10 px-3 py-1 text-xs font-semibold text-brand-600 dark:text-brand-400">
                    <x-icon name="store" :size="14" /> <span x-text="$t('home.badge')"></span>
                </span>
                <h1 class="mt-5 text-4xl font-bold leading-tight text-heading sm:text-5xl" x-text="$t('home.heroTitle')"></h1>
                <p class="mt-4 max-w-lg text-base text-muted" x-text="$t('home.heroSubtitle')"></p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('products') }}" class="flex h-12 items-center gap-2 rounded-xl bg-brand-500 px-6 text-sm font-semibold text-white shadow-theme-md transition hover:bg-brand-600">
                        <x-icon name="cart" :size="18" /> <span x-text="$t('home.shopNow')"></span>
                    </a>
                    <a href="{{ route('stores') }}" class="flex h-12 items-center gap-2 rounded-xl border border-themed bg-white px-6 text-sm font-semibold text-body transition hover:bg-gray-50 dark:bg-gray-dark dark:hover:bg-gray-800">
                        <x-icon name="store" :size="18" /> <span x-text="$t('home.exploreStores')"></span>
                    </a>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                @foreach ($featured as $i => $p)
                    @if ($i < 4)
                        <img src="{{ \App\Support\MkData::productImages($p['photo'], 1)[0] }}" alt="{{ $p['name'] }}"
                            class="aspect-square w-full rounded-2xl object-cover shadow-theme-md {{ $i % 2 ? 'translate-y-6' : '' }}" loading="lazy" />
                    @endif
                @endforeach
            </div>
        </div>
    </section>

    {{-- Categories --}}
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <h2 class="text-xl font-bold text-heading" x-text="$t('home.categories')"></h2>
        <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-8">
            @foreach ($categories as $c)
                <a href="{{ route('products', ['categoria' => $c['id']]) }}"
                    class="surface-card flex flex-col items-center gap-2 rounded-2xl border p-4 text-center transition hover:border-brand-300 hover:shadow-theme-sm">
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon :name="$c['icon']" :size="22" />
                    </span>
                    <span class="text-xs font-medium text-body">{{ $c['name'] }}</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Featured products --}}
    <section class="mx-auto max-w-7xl px-4 pb-14 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-heading" x-text="$t('home.featured')"></h2>
            <a href="{{ route('products') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
        </div>
        <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($featured as $p)
                <x-mk.product-card :product="$p" />
            @endforeach
        </div>
    </section>

    {{-- Featured stores --}}
    <section class="border-t border-themed bg-gray-50 dark:bg-gray-900/40">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-heading" x-text="$t('home.topStores')"></h2>
                <a href="{{ route('stores') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
            </div>
            <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($featuredStores as $s)
                    <x-mk.store-card :store="$s" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-3xl bg-brand-500 px-8 py-12 text-center text-white shadow-theme-lg sm:px-16">
            <h2 class="text-2xl font-bold sm:text-3xl" x-text="$t('home.ctaTitle')"></h2>
            <p class="mx-auto mt-3 max-w-2xl text-sm text-white/80" x-text="$t('home.ctaSubtitle')"></p>
            <a href="{{ route('register') }}" class="mt-8 inline-flex h-12 items-center gap-2 rounded-xl bg-white px-7 text-sm font-semibold text-brand-600 transition hover:bg-brand-50">
                <x-icon name="store" :size="18" /> <span x-text="$t('home.ctaButton')"></span>
            </a>
        </div>
    </section>
</x-layout.public>
