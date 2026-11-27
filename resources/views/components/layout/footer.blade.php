<footer class="border-t border-themed bg-white dark:bg-gray-dark">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 gap-8 md:grid-cols-4">
            <div class="col-span-2 md:col-span-1">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-500 text-lg font-bold text-white">M</span>
                    <span class="text-lg font-bold text-heading" x-text="$t('brand')"></span>
                </a>
                <p class="mt-4 max-w-xs text-sm text-muted" x-text="$t('footer.tagline')"></p>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-heading" x-text="$t('nav.products')"></h4>
                <ul class="mt-4 space-y-2 text-sm">
                    @foreach (array_slice($categories, 0, 5) as $c)
                        <li><a href="{{ route('products', ['categoria' => $c['id']]) }}" class="text-muted transition hover:text-brand-600">{{ $c['name'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-heading" x-text="$t('nav.stores')"></h4>
                <ul class="mt-4 space-y-2 text-sm">
                    <li><a href="{{ route('stores') }}" class="text-muted transition hover:text-brand-600" x-text="$t('home.topStores')"></a></li>
                    <li><a href="{{ route('about') }}" class="text-muted transition hover:text-brand-600" x-text="$t('nav.about')"></a></li>
                    <li><a href="{{ route('login') }}" class="text-muted transition hover:text-brand-600" x-text="$t('home.ctaButton')"></a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-heading" x-text="$t('footer.help')"></h4>
                <ul class="mt-4 space-y-2 text-sm">
                    <li><a href="#" class="text-muted transition hover:text-brand-600" x-text="$t('footer.docs')"></a></li>
                    <li><a href="#" class="text-muted transition hover:text-brand-600" x-text="$t('footer.privacy')"></a></li>
                    <li><button type="button" @click="$store.ui.openCookieBanner()" class="text-muted transition hover:text-brand-600" x-text="$t('cookie.title')"></button></li>
                </ul>
            </div>
        </div>

        <div class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-themed pt-6 text-sm text-muted sm:flex-row">
            <p>© {{ date('Y') }} <span x-text="$t('brand')"></span>. <span x-text="$t('footer.rights')"></span></p>
            <x-ui.language-switcher />
        </div>
    </div>
</footer>
