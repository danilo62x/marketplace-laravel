<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8"
        x-data="productsView({
            initialSort: @js($initialSort),
            initialCategory: {{ (int) $initialCategory }},
            initialStore: {{ (int) $initialStore }},
            initialQuery: @js($initialQuery),
        })">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('catalog.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('catalog.count', { count: filtered.length })"></p>
        </div>

        <div class="grid gap-6 lg:grid-cols-[260px_1fr]">
            {{-- Filters sidebar --}}
            <aside class="space-y-6">
                <div class="surface-card rounded-2xl border p-5">
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="search" :size="16" /></span>
                        <input type="search" x-model.debounce.300ms="query" :placeholder="$t('catalog.searchPlaceholder')"
                            class="h-10 w-full rounded-lg border border-themed bg-gray-50 pl-9 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                    </div>
                </div>

                <div class="surface-card space-y-5 rounded-2xl border p-5">
                    {{-- Category --}}
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted" x-text="$t('catalog.allCategories')"></label>
                        <select x-model.number="categoryId" class="h-10 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none dark:bg-gray-900">
                            <option value="0" x-text="$t('catalog.allCategories')"></option>
                            <template x-for="c in categories" :key="c.id">
                                <option :value="c.id" x-text="c.name"></option>
                            </template>
                        </select>
                    </div>
                    {{-- Store --}}
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted" x-text="$t('catalog.allStores')"></label>
                        <select x-model.number="storeId" class="h-10 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none dark:bg-gray-900">
                            <option value="0" x-text="$t('catalog.allStores')"></option>
                            <template x-for="s in activeStores" :key="s.id">
                                <option :value="s.id" x-text="s.name"></option>
                            </template>
                        </select>
                    </div>
                    {{-- Price --}}
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">
                            <span x-text="$t('catalog.maxPrice')"></span>: <span class="text-brand-600" x-text="$currency(maxPrice)"></span>
                        </label>
                        <input type="range" :min="bounds.min" :max="bounds.max" step="10" x-model.number="maxPrice" class="w-full accent-brand-500" />
                    </div>
                    {{-- Rating --}}
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted" x-text="$t('catalog.anyRating')"></label>
                        <div class="flex flex-col gap-1">
                            <template x-for="r in [4, 3, 2]" :key="r">
                                <button type="button" @click="minRating = (minRating === r ? 0 : r)"
                                    class="flex items-center gap-2 rounded-lg px-2 py-1.5 text-sm transition"
                                    :class="minRating === r ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/15' : 'text-body hover:bg-gray-50 dark:hover:bg-gray-800'">
                                    <x-mk.rating-stars rating="r" :size="13" />
                                    <span x-text="$t('catalog.ratingPlus', { rating: r })"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                    <button type="button" @click="reset()" class="flex w-full items-center justify-center gap-2 rounded-lg border border-themed py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                        <x-icon name="refresh" :size="14" /> <span x-text="$t('catalog.reset')"></span>
                    </button>
                </div>
            </aside>

            {{-- Results --}}
            <div>
                <div class="mb-4 flex items-center justify-between gap-3">
                    <p class="text-sm text-muted" x-text="$t('catalog.count', { count: filtered.length })"></p>
                    <select x-model="sort" class="h-10 rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none dark:bg-gray-900">
                        <option value="relevance" x-text="$t('catalog.sort.relevance')"></option>
                        <option value="price-asc" x-text="$t('catalog.sort.priceAsc')"></option>
                        <option value="price-desc" x-text="$t('catalog.sort.priceDesc')"></option>
                        <option value="rating" x-text="$t('catalog.sort.rating')"></option>
                        <option value="sales" x-text="$t('catalog.sort.sales')"></option>
                        <option value="newest" x-text="$t('catalog.sort.newest')"></option>
                    </select>
                </div>

                <template x-if="pageItems.length === 0">
                    <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-themed py-20 text-center">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-muted dark:bg-gray-800"><x-icon name="package" :size="26" /></span>
                        <h3 class="mt-4 text-base font-semibold text-heading" x-text="$t('catalog.emptyTitle')"></h3>
                        <p class="mt-1 max-w-sm text-sm text-muted" x-text="$t('catalog.emptyDesc')"></p>
                    </div>
                </template>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3" x-show="pageItems.length > 0">
                    <template x-for="p in pageItems" :key="p.id">
                        <div class="surface-card group flex h-full flex-col overflow-hidden rounded-2xl border transition hover:shadow-theme-md">
                            <a :href="`/produtos/${p.slug}`" class="relative block aspect-square overflow-hidden bg-gray-100 dark:bg-gray-800">
                                <img :src="img(p)" :alt="p.name" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
                                <span x-show="discount(p) > 0" class="absolute left-3 top-3 rounded-full bg-error-500 px-2.5 py-1 text-xs font-semibold text-white" x-text="`-${discount(p)}%`"></span>
                            </a>
                            <div class="flex flex-1 flex-col p-4">
                                <a :href="`/lojas/${storeSlug(p.storeId)}`" class="text-xs font-medium uppercase tracking-wide text-muted hover:text-brand-600" x-text="$store.shop.storeName(p.storeId)"></a>
                                <a :href="`/produtos/${p.slug}`" class="mt-1 line-clamp-2 text-sm font-semibold text-heading group-hover:text-brand-600" x-text="p.name"></a>
                                <div class="mt-2 flex items-center gap-1.5">
                                    <span class="text-warning-400" x-text="'★'.repeat(Math.round(p.rating))"></span>
                                    <span class="text-xs text-muted" x-text="`(${p.reviewsCount})`"></span>
                                </div>
                                <div class="mt-3 flex flex-wrap items-baseline gap-2">
                                    <span class="text-base font-bold text-heading" x-text="$currency(p.price)"></span>
                                    <template x-if="p.priceOld"><span class="text-sm text-muted line-through" x-text="$currency(p.priceOld)"></span></template>
                                </div>
                                <button type="button" @click="add(p)" :disabled="p.stock <= 0"
                                    class="mt-3 flex h-10 items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-50">
                                    <x-icon name="cart" :size="16" />
                                    <span x-text="p.stock <= 0 ? $t('product.outOfStock') : $t('product.addToCart')"></span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Pagination --}}
                <div class="mt-8 flex items-center justify-center gap-1" x-show="totalPages > 1">
                    <button type="button" @click="goTo(current - 1)" :disabled="current <= 1"
                        class="flex h-9 items-center gap-1 rounded-lg border border-themed px-3 text-sm text-body disabled:opacity-40">
                        <x-icon name="chevron-left" :size="14" /> <span x-text="$t('common.previous')"></span>
                    </button>
                    <template x-for="n in totalPages" :key="n">
                        <button type="button" @click="goTo(n)"
                            class="h-9 w-9 rounded-lg text-sm font-medium transition"
                            :class="n === current ? 'bg-brand-500 text-white' : 'border border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800'"
                            x-text="n"></button>
                    </template>
                    <button type="button" @click="goTo(current + 1)" :disabled="current >= totalPages"
                        class="flex h-9 items-center gap-1 rounded-lg border border-themed px-3 text-sm text-body disabled:opacity-40">
                        <span x-text="$t('common.next')"></span> <x-icon name="chevron-right" :size="14" />
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function productsView(opts) {
                const PER_PAGE = 9;
                return {
                    query: opts.initialQuery || '',
                    categoryId: opts.initialCategory || 0,
                    storeId: opts.initialStore || 0,
                    maxPrice: (window.MK.priceBounds && window.MK.priceBounds.max) || 2200,
                    minRating: 0,
                    sort: opts.initialSort || 'relevance',
                    page: 1,

                    get bounds() { return window.MK.priceBounds || { min: 0, max: 2200 }; },
                    get categories() { return $store.shop.categories; },
                    get activeStores() { return $store.shop.stores.filter(s => s.status === 'ativo'); },
                    get filtered() {
                        const list = window.mkHelpers.filterProducts($store.shop.products, {
                            query: this.query,
                            categoryId: this.categoryId || null,
                            storeId: this.storeId || null,
                            maxPrice: this.maxPrice,
                            minRating: this.minRating || null,
                        });
                        return window.mkHelpers.sortProducts(list, this.sort);
                    },
                    get totalPages() { return Math.max(1, Math.ceil(this.filtered.length / PER_PAGE)); },
                    get current() { return Math.min(this.page, this.totalPages); },
                    get pageItems() { return window.mkHelpers.paginate(this.filtered, this.current, PER_PAGE); },

                    goTo(p) { if (p >= 1 && p <= this.totalPages) this.page = p; },
                    reset() { this.query = ''; this.categoryId = 0; this.storeId = 0; this.maxPrice = this.bounds.max; this.minRating = 0; this.page = 1; },
                    img(p) { return window.mkHelpers.productImage(p.photo, 0); },
                    discount(p) { return window.mkHelpers.discountPercent(p.price, p.priceOld); },
                    storeSlug(id) { return $store.shop.storeById(id)?.slug || ''; },
                    add(p) {
                        if (p.stock <= 0) return;
                        $store.cart.addItem({ productId: p.id, storeId: p.storeId, storeName: $store.shop.storeName(p.storeId), slug: p.slug, name: p.name, price: p.price, photo: p.photo, stock: p.stock }, 1);
                        $store.ui.notifySuccess($t('product.addedToCart'));
                    },

                    init() {
                        this.$watch('query', () => this.page = 1);
                        this.$watch('categoryId', () => this.page = 1);
                        this.$watch('storeId', () => this.page = 1);
                        this.$watch('maxPrice', () => this.page = 1);
                        this.$watch('minRating', () => this.page = 1);
                        this.$watch('sort', () => this.page = 1);
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
