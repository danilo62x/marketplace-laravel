<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($pct = (!empty($product['priceOld']) && $product['priceOld'] > $product['price']) ? (int) round((($product['priceOld'] - $product['price']) / $product['priceOld']) * 100) : 0)
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="mb-6 flex items-center gap-2 text-sm text-muted">
            <a href="{{ route('home') }}" class="hover:text-brand-600" x-text="$t('nav.home')"></a>
            <x-icon name="chevron-right" :size="14" />
            <a href="{{ route('products') }}" class="hover:text-brand-600" x-text="$t('nav.products')"></a>
            <x-icon name="chevron-right" :size="14" />
            <span class="text-body">{{ $product['name'] }}</span>
        </nav>

        <div class="grid gap-10 lg:grid-cols-2"
            x-data="{
                images: @js($images),
                active: 0,
                product: @js([
                    'productId' => $product['id'], 'storeId' => $product['storeId'], 'storeName' => $store['name'] ?? '',
                    'slug' => $product['slug'], 'name' => $product['name'], 'price' => $product['price'], 'photo' => $product['photo'], 'stock' => $product['stock'],
                ]),
                qty: 1,
                add() {
                    $store.cart.addItem(this.product, this.qty);
                    $store.ui.notifySuccess($t('product.addedToCart'));
                }
            }">
            {{-- Gallery --}}
            <div>
                <div class="overflow-hidden rounded-2xl bg-gray-100 dark:bg-gray-800">
                    <img :src="images[active]" alt="{{ $product['name'] }}" class="aspect-square w-full object-cover" />
                </div>
                <div class="mt-4 grid grid-cols-4 gap-3">
                    <template x-for="(img, i) in images" :key="i">
                        <button type="button" @click="active = i"
                            class="overflow-hidden rounded-xl border-2 transition"
                            :class="active === i ? 'border-brand-500' : 'border-transparent'">
                            <img :src="img" alt="" class="aspect-square w-full object-cover" />
                        </button>
                    </template>
                </div>
            </div>

            {{-- Info --}}
            <div>
                <a href="{{ route('store', $store['slug'] ?? '#') }}" class="inline-flex items-center gap-2 rounded-full border border-themed px-3 py-1.5 text-sm font-medium text-body transition hover:border-brand-300 hover:text-brand-600">
                    <img src="{{ $store['logo'] ?? '' }}" alt="" class="h-6 w-6 rounded-full object-cover" />
                    {{ $store['name'] ?? '' }}
                </a>
                <h1 class="mt-4 text-2xl font-bold text-heading sm:text-3xl">{{ $product['name'] }}</h1>
                <div class="mt-3 flex items-center gap-3">
                    <x-mk.rating-stars :rating="$product['rating']" :count="$product['reviewsCount']" :size="16" />
                    <span class="text-sm text-muted" x-text="$t('product.soldCount', { count: {{ $product['sales'] }} })"></span>
                </div>

                <div class="mt-5 flex flex-wrap items-baseline gap-3">
                    <span class="text-3xl font-bold text-heading" x-text="$currency({{ $product['price'] }})"></span>
                    @if (!empty($product['priceOld']))
                        <span class="text-lg text-muted line-through" x-text="$currency({{ $product['priceOld'] }})"></span>
                        <span class="rounded-full bg-error-50 px-2.5 py-1 text-xs font-semibold text-error-600 dark:bg-error-500/15">-{{ $pct }}%</span>
                    @endif
                </div>

                <p class="mt-5 text-sm leading-relaxed text-muted">{{ $product['description'] }}</p>

                <div class="mt-6 flex items-center gap-2 text-sm">
                    @if ($product['stock'] > 0)
                        <span class="inline-flex items-center gap-1.5 text-success-600"><x-icon name="check" :size="16" /> <span x-text="$t('product.inStock', { count: {{ $product['stock'] }} })"></span></span>
                    @else
                        <span class="inline-flex items-center gap-1.5 text-error-600"><x-icon name="x" :size="16" /> <span x-text="$t('product.outOfStock')"></span></span>
                    @endif
                </div>

                {{-- Add to cart --}}
                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <div class="flex h-12 items-center rounded-xl border border-themed">
                        <button type="button" @click="qty = Math.max(1, qty - 1)" class="flex h-full w-11 items-center justify-center text-body"><x-icon name="minus" :size="16" /></button>
                        <span class="w-10 text-center text-sm font-semibold text-heading" x-text="qty"></span>
                        <button type="button" @click="qty = Math.min({{ $product['stock'] }}, qty + 1)" class="flex h-full w-11 items-center justify-center text-body"><x-icon name="plus" :size="16" /></button>
                    </div>
                    <button type="button" @click="add()" @if ($product['stock'] <= 0) disabled @endif
                        class="flex h-12 flex-1 items-center justify-center gap-2 rounded-xl bg-brand-500 px-6 text-sm font-semibold text-white transition hover:bg-brand-600 disabled:opacity-50">
                        <x-icon name="cart" :size="18" /> <span x-text="$t('product.addToCart')"></span>
                    </button>
                </div>

                {{-- Trust badges --}}
                <div class="mt-7 grid grid-cols-3 gap-3 border-t border-themed pt-6 text-center">
                    <div class="flex flex-col items-center gap-1.5 text-xs text-muted"><x-icon name="truck" :size="20" class="text-brand-500" /><span x-text="$t('product.shipFast')"></span></div>
                    <div class="flex flex-col items-center gap-1.5 text-xs text-muted"><x-icon name="shield" :size="20" class="text-brand-500" /><span x-text="$t('product.buyerProtection')"></span></div>
                    <div class="flex flex-col items-center gap-1.5 text-xs text-muted"><x-icon name="refresh" :size="20" class="text-brand-500" /><span x-text="$t('product.easyReturns')"></span></div>
                </div>
            </div>
        </div>

        {{-- Reviews --}}
        <section class="mt-12">
            <h2 class="text-xl font-bold text-heading" x-text="$t('product.reviews')"></h2>
            @if (count($reviews) === 0)
                <p class="mt-4 text-sm text-muted" x-text="$t('product.noReviews')"></p>
            @else
                <div class="mt-5 space-y-4">
                    @foreach ($reviews as $r)
                        <div class="surface-card rounded-2xl border p-5">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <img src="{{ \App\Support\MkData::avatar((string) $r['id']) }}" alt="" class="h-10 w-10 rounded-full object-cover" />
                                    <div>
                                        <p class="text-sm font-semibold text-heading">{{ $r['author'] }}</p>
                                        <span class="text-warning-400 text-sm">{{ str_repeat('★', (int) $r['rating']) }}</span>
                                    </div>
                                </div>
                                <span class="text-xs text-muted" x-text="$date(@js($r['date']))"></span>
                            </div>
                            <p class="mt-3 text-sm text-body">{{ $r['comment'] }}</p>
                            @if (!empty($r['reply']))
                                <div class="mt-3 rounded-xl bg-gray-50 p-3 dark:bg-gray-800">
                                    <p class="text-xs font-semibold text-brand-600" x-text="$t('product.sellerReply')"></p>
                                    <p class="mt-1 text-sm text-muted">{{ $r['reply'] }}</p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Related --}}
        @if (count($related) > 0)
            <section class="mt-12">
                <h2 class="text-xl font-bold text-heading" x-text="$t('product.related')"></h2>
                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($related as $p)
                        <x-mk.product-card :product="$p" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layout.public>
