<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="ordersView()">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('orders.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('orders.subtitle', { count: filtered.length })"></p>
        </div>

        {{-- Filters --}}
        <div class="surface-card mb-5 rounded-2xl border p-4">
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
                <div class="lg:col-span-2">
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="search" :size="16" /></span>
                        <input type="search" x-model="query" :placeholder="$t('common.search')"
                            class="h-10 w-full rounded-lg border border-themed bg-gray-50 pl-9 pr-3 text-sm text-body outline-none dark:bg-gray-900" />
                    </div>
                </div>
                <select x-model="status" class="h-10 rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none dark:bg-gray-900">
                    <option value="" x-text="$t('orders.allStatuses')"></option>
                    <option value="pago" x-text="$t('status.order.pago')"></option>
                    <option value="enviado" x-text="$t('status.order.enviado')"></option>
                    <option value="entregue" x-text="$t('status.order.entregue')"></option>
                </select>
                <input type="date" x-model="from" :title="$t('orders.from')" class="h-10 rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none dark:bg-gray-900" />
                <input type="date" x-model="to" :title="$t('orders.to')" class="h-10 rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none dark:bg-gray-900" />
            </div>
        </div>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed bg-gray-50 text-muted dark:bg-gray-900/40">
                            <th class="px-4 py-3 font-medium" x-text="$t('orders.columns.id')"></th>
                            <th class="px-4 py-3 font-medium" x-text="$t('orders.columns.buyer')"></th>
                            <th class="px-4 py-3 font-medium" x-text="$t('orders.columns.stores')"></th>
                            <th class="px-4 py-3 font-medium" x-text="$t('orders.columns.date')"></th>
                            <th class="px-4 py-3 font-medium" x-text="$t('orders.columns.total')"></th>
                            <th class="px-4 py-3 font-medium" x-text="$t('orders.columns.commission')"></th>
                            <th class="px-4 py-3 font-medium" x-text="$t('orders.columns.status')"></th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="o in pageItems" :key="o.id">
                            <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-gray-800/40">
                                <td class="px-4 py-3 font-medium text-heading" x-text="o.id"></td>
                                <td class="px-4 py-3 text-muted" x-text="o.buyer"></td>
                                <td class="px-4 py-3 text-muted" x-text="o.storeIds.length"></td>
                                <td class="px-4 py-3 text-muted" x-text="$date(o.date)"></td>
                                <td class="px-4 py-3 font-medium text-heading" x-text="$currency(o.total)"></td>
                                <td class="px-4 py-3 text-muted" x-text="$currency(o.commission)"></td>
                                <td class="px-4 py-3"><x-mk.status-pill kind="order" status="o.status" /></td>
                                <td class="px-4 py-3 text-right">
                                    <button type="button" @click="open(o)" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('orders.view')"></button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
                <template x-if="pageItems.length === 0">
                    <p class="py-12 text-center text-sm text-muted" x-text="$t('common.noResults')"></p>
                </template>
            </div>
            {{-- Pagination --}}
            <div class="flex items-center justify-between border-t border-themed px-4 py-3" x-show="totalPages > 1">
                <button type="button" @click="page = Math.max(1, page - 1)" :disabled="page <= 1" class="flex items-center gap-1 rounded-lg border border-themed px-3 py-1.5 text-sm text-body disabled:opacity-40">
                    <x-icon name="chevron-left" :size="14" /> <span x-text="$t('common.previous')"></span>
                </button>
                <span class="text-sm text-muted" x-text="`${page} / ${totalPages}`"></span>
                <button type="button" @click="page = Math.min(totalPages, page + 1)" :disabled="page >= totalPages" class="flex items-center gap-1 rounded-lg border border-themed px-3 py-1.5 text-sm text-body disabled:opacity-40">
                    <span x-text="$t('common.next')"></span> <x-icon name="chevron-right" :size="14" />
                </button>
            </div>
        </div>

        {{-- Detail drawer --}}
        <div x-show="drawerOpen" x-cloak class="fixed inset-0 z-[80]" @keydown.escape.window="drawerOpen = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="drawerOpen = false"></div>
            <div class="surface-card absolute right-0 top-0 flex h-full w-full max-w-md flex-col border-l shadow-theme-xl"
                x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full">
                <template x-if="current">
                    <div class="flex h-full flex-col">
                        <div class="flex items-center justify-between border-b border-themed p-5">
                            <h2 class="text-lg font-semibold text-heading" x-text="$t('orders.detailTitle', { id: current.id })"></h2>
                            <button type="button" @click="drawerOpen = false" class="flex h-8 w-8 items-center justify-center rounded-lg text-muted hover:bg-gray-100 dark:hover:bg-gray-800"><x-icon name="x" :size="18" /></button>
                        </div>
                        <div class="flex-1 space-y-5 overflow-y-auto p-5">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-heading" x-text="current.buyer"></p>
                                    <p class="text-xs text-muted" x-text="current.buyerEmail"></p>
                                </div>
                                <x-mk.status-pill kind="order" status="current.status" />
                            </div>
                            <div>
                                <h3 class="mb-2 text-sm font-semibold text-heading" x-text="$t('orders.items')"></h3>
                                <ul class="space-y-3">
                                    <template x-for="(it, i) in current.items" :key="i">
                                        <li class="flex gap-3">
                                            <img :src="window.mkHelpers.productImage(it.photo, 0)" alt="" class="h-12 w-12 rounded-lg object-cover" />
                                            <div class="flex-1">
                                                <p class="line-clamp-1 text-sm font-medium text-heading" x-text="it.name"></p>
                                                <p class="text-xs text-muted" x-text="$store.shop.storeName(it.storeId)"></p>
                                                <p class="text-xs text-muted" x-text="$t('orders.qty', { qty: it.qty }) + ' · ' + $currency(it.price)"></p>
                                            </div>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                            <dl class="space-y-2 border-t border-themed pt-4 text-sm">
                                <div class="flex justify-between"><dt class="text-muted" x-text="$t('orders.columns.total')"></dt><dd class="font-medium text-heading" x-text="$currency(current.total)"></dd></div>
                                <div class="flex justify-between"><dt class="text-muted" x-text="$t('orders.columns.commission')"></dt><dd class="text-muted" x-text="$currency(current.commission)"></dd></div>
                                <div class="flex justify-between"><dt class="text-muted" x-text="$t('orders.payout')"></dt><dd class="font-semibold text-success-600" x-text="$currency(current.payout)"></dd></div>
                            </dl>
                        </div>
                        <div class="border-t border-themed p-5">
                            <button type="button" x-show="current.status !== 'entregue'" @click="advance()"
                                class="flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-semibold text-white hover:bg-brand-600">
                                <x-icon name="arrow-right" :size="16" /> <span x-text="$t('orders.advanceStatus')"></span>
                            </button>
                            <p x-show="current.status === 'entregue'" class="text-center text-sm text-muted" x-text="$t('orders.completed')"></p>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function ordersView() {
                const PER_PAGE = 10;
                return {
                    query: '', status: '', from: '', to: '', page: 1,
                    drawerOpen: false, currentId: null,
                    get current() { return $store.shop.orders.find(o => o.id === this.currentId) || null; },
                    get filtered() {
                        return window.mkHelpers.filterOrders($store.shop.orders, { query: this.query, status: this.status, from: this.from, to: this.to });
                    },
                    get totalPages() { return Math.max(1, Math.ceil(this.filtered.length / PER_PAGE)); },
                    get pageItems() { return window.mkHelpers.paginate(this.filtered, Math.min(this.page, this.totalPages), PER_PAGE); },
                    open(o) { this.currentId = o.id; this.drawerOpen = true; },
                    advance() { if (this.current) { $store.shop.advanceOrderStatus(this.current.id); $store.ui.notifySuccess($t('orders.statusAdvanced')); } },
                    init() {
                        ['query', 'status', 'from', 'to'].forEach(k => this.$watch(k, () => this.page = 1));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
