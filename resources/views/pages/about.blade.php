<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="text-center">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-500/10 px-3 py-1 text-xs font-semibold text-brand-600 dark:text-brand-400" x-text="$t('about.badge')"></span>
            <h1 class="mt-5 text-3xl font-bold text-heading sm:text-4xl" x-text="$t('about.title')"></h1>
            <p class="mx-auto mt-4 max-w-2xl text-base text-muted" x-text="$t('about.intro')"></p>
        </div>

        {{-- Stats --}}
        <div class="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-4">
            @php($stats = [
                ['value' => $storeCount, 'key' => 'about.stats.stores'],
                ['value' => $productCount, 'key' => 'about.stats.products'],
                ['value' => '120k+', 'key' => 'about.stats.customers'],
                ['value' => '4.8', 'key' => 'about.stats.rating'],
            ])
            @foreach ($stats as $st)
                <div class="surface-card rounded-2xl border p-6 text-center">
                    <p class="text-2xl font-bold text-brand-600 dark:text-brand-400">{{ $st['value'] }}</p>
                    <p class="mt-1 text-xs text-muted" x-text="$t('{{ $st['key'] }}')"></p>
                </div>
            @endforeach
        </div>

        {{-- Values --}}
        <div class="mt-12 grid grid-cols-1 gap-5 sm:grid-cols-2">
            @php($values = [
                ['icon' => 'store', 'key' => 'multistore'],
                ['icon' => 'shield', 'key' => 'secure'],
                ['icon' => 'truck', 'key' => 'fast'],
                ['icon' => 'dollar', 'key' => 'fair'],
            ])
            @foreach ($values as $v)
                <div class="surface-card flex gap-4 rounded-2xl border p-6">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon name="{{ $v['icon'] }}" :size="22" />
                    </span>
                    <div>
                        <h3 class="text-base font-semibold text-heading" x-text="$t('about.values.{{ $v['key'] }}.title')"></h3>
                        <p class="mt-1 text-sm text-muted" x-text="$t('about.values.{{ $v['key'] }}.desc')"></p>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- CTA --}}
        <div class="mt-14 overflow-hidden rounded-3xl bg-brand-500 px-8 py-12 text-center text-white shadow-theme-lg">
            <h2 class="text-2xl font-bold" x-text="$t('about.ctaTitle')"></h2>
            <p class="mx-auto mt-3 max-w-xl text-sm text-white/80" x-text="$t('about.ctaSubtitle')"></p>
            <a href="{{ route('register') }}" class="mt-7 inline-flex h-12 items-center gap-2 rounded-xl bg-white px-7 text-sm font-semibold text-brand-600 transition hover:bg-brand-50">
                <x-icon name="store" :size="18" /> <span x-text="$t('about.ctaButton')"></span>
            </a>
        </div>
    </div>
</x-layout.public>
