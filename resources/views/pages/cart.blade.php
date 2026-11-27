<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8" x-data>
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-heading" x-text="$t('cart.title')"></h1>
                <p class="mt-1 text-sm text-muted" x-show="$store.cart.count > 0"
                    x-text="$t('cart.summary', { items: $store.cart.count, stores: $store.cart.storeCount })"></p>
            </div>
            <button type="button" x-show="$store.cart.count > 0" @click="$store.cart.clear()"
                class="flex items-center gap-2 rounded-lg border border-themed px-3 py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                <x-icon name="trash" :size="15" /> <span x-text="$t('cart.clearAll')"></span>
            </button>
        </div>

        {{-- Empty --}}
        <template x-if="$store.cart.count === 0">
            <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-themed py-20 text-center">
                <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 text-muted dark:bg-gray-800"><x-icon name="cart" :size="30" /></span>
                <h3 class="mt-4 text-lg font-semibold text-heading" x-text="$t('cart.emptyTitle')"></h3>
                <p class="mt-1 max-w-sm text-sm text-muted" x-text="$t('cart.emptyDesc')"></p>
                <a href="{{ route('products') }}" class="mt-6 flex h-11 items-center gap-2 rounded-xl bg-brand-500 px-6 text-sm font-semibold text-white transition hover:bg-brand-600">
                    <x-icon name="cart" :size="16" /> <span x-text="$t('cart.startShopping')"></span>
                </a>
            </div>
        </template>

        <div class="grid gap-6 lg:grid-cols-[1fr_360px]" x-show="$store.cart.count > 0">
            {{-- Groups by store --}}
            <div class="space-y-5">
                <template x-for="group in $store.cart.groups" :key="group.storeId">
                    <div class="surface-card overflow-hidden rounded-2xl border">
                        <div class="flex items-center justify-between border-b border-themed bg-gray-50 px-5 py-3 dark:bg-gray-900/40">
                            <a :href="`/lojas/${$store.shop.storeById(group.storeId)?.slug || ''}`" class="flex items-center gap-2 text-sm font-semibold text-heading hover:text-brand-600">
                                <x-icon name="store" :size="16" class="text-brand-500" /> <span x-text="group.storeName"></span>
                            </a>
                            <button type="button" @click="$store.cart.clearStore(group.storeId)" class="text-xs font-medium text-muted hover:text-error-500" x-text="$t('cart.removeStore')"></button>
                        </div>
                        <ul class="divide-y divide-themed">
                            <template x-for="item in group.items" :key="item.id">
                                <li class="flex gap-4 px-5 py-4">
                                    <a :href="`/produtos/${item.slug}`" class="h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-gray-100 dark:bg-gray-800">
                                        <img :src="window.mkHelpers.productImage(item.photo, 0)" :alt="item.name" class="h-full w-full object-cover" />
                                    </a>
                                    <div class="flex flex-1 flex-col">
                                        <a :href="`/produtos/${item.slug}`" class="line-clamp-2 text-sm font-medium text-heading hover:text-brand-600" x-text="item.name"></a>
                                        <span class="mt-1 text-sm font-semibold text-brand-600" x-text="$currency(item.price)"></span>
                                        <div class="mt-auto flex items-center justify-between pt-2">
                                            <div class="flex h-9 items-center rounded-lg border border-themed">
                                                <button type="button" @click="$store.cart.decrement(item.id)" class="flex h-full w-8 items-center justify-center text-body"><x-icon name="minus" :size="14" /></button>
                                                <span class="w-8 text-center text-sm font-semibold text-heading" x-text="item.qty"></span>
                                                <button type="button" @click="$store.cart.increment(item.id)" class="flex h-full w-8 items-center justify-center text-body"><x-icon name="plus" :size="14" /></button>
                                            </div>
                                            <button type="button" @click="$store.cart.removeItem(item.id)" class="flex items-center gap-1 text-xs text-muted hover:text-error-500">
                                                <x-icon name="trash" :size="14" /> <span x-text="$t('cart.remove')"></span>
                                            </button>
                                        </div>
                                    </div>
                                </li>
                            </template>
                        </ul>
                        <div class="flex items-center justify-between border-t border-themed px-5 py-3 text-sm">
                            <span class="text-muted" x-text="$t('cart.storeSubtotal', { count: group.count })"></span>
                            <span class="font-semibold text-heading" x-text="$currency(group.subtotal)"></span>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Summary --}}
            <aside class="h-fit lg:sticky lg:top-24">
                <div class="surface-card rounded-2xl border p-6"
                    x-data="{ get shipping() { const s = $store.cart.subtotal; return (s === 0 || s >= 299) ? 0 : 24.9; }, get total() { return $store.cart.subtotal + this.shipping; } }">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('cart.orderSummary')"></h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex items-center justify-between">
                            <dt class="text-muted" x-text="$t('cart.subtotal')"></dt>
                            <dd class="font-medium text-heading" x-text="$currency($store.cart.subtotal)"></dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-muted" x-text="$t('cart.shipping')"></dt>
                            <dd class="font-medium" :class="shipping === 0 ? 'text-success-600' : 'text-heading'" x-text="shipping === 0 ? $t('cart.free') : $currency(shipping)"></dd>
                        </div>
                        <div class="flex items-center justify-between border-t border-themed pt-3 text-base">
                            <dt class="font-semibold text-heading" x-text="$t('cart.total')"></dt>
                            <dd class="font-bold text-heading" x-text="$currency(total)"></dd>
                        </div>
                    </dl>
                    <p class="mt-3 text-xs text-muted" x-show="$store.cart.subtotal < 299" x-text="$t('cart.shippingNote', { value: $currency(299) })"></p>
                    <button type="button" @click="$store.ui.notifyWarning($t('cart.checkoutDemo'))"
                        class="mt-5 flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-brand-500 text-sm font-semibold text-white transition hover:bg-brand-600">
                        <x-icon name="credit-card" :size="18" /> <span x-text="$t('cart.checkout')"></span>
                    </button>
                </div>
            </aside>
        </div>
    </div>
</x-layout.public>
