<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="sellersView()">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('sellers.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('sellers.subtitle', { count: $store.shop.stores.length })"></p>
        </div>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed bg-gray-50 text-muted dark:bg-gray-900/40">
                            <th class="px-4 py-3 font-medium" x-text="$t('sellers.columns.store')"></th>
                            <th class="px-4 py-3 font-medium" x-text="$t('sellers.columns.products')"></th>
                            <th class="px-4 py-3 font-medium" x-text="$t('sellers.columns.rating')"></th>
                            <th class="px-4 py-3 font-medium" x-text="$t('sellers.columns.commission')"></th>
                            <th class="px-4 py-3 font-medium" x-text="$t('sellers.columns.status')"></th>
                            <th class="px-4 py-3 font-medium" x-text="$t('sellers.columns.joined')"></th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="s in $store.shop.stores" :key="s.id">
                            <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-gray-800/40">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <img :src="s.logo" alt="" class="h-9 w-9 rounded-lg object-cover" />
                                        <div>
                                            <p class="font-medium text-heading" x-text="s.name"></p>
                                            <p class="text-xs text-muted" x-text="s.owner"></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-muted" x-text="s.productCount"></td>
                                <td class="px-4 py-3"><x-mk.rating-stars rating="s.rating" :size="13" /></td>
                                <td class="px-4 py-3 font-medium text-heading" x-text="s.commission + '%'"></td>
                                <td class="px-4 py-3"><x-mk.status-pill kind="seller" status="s.status" /></td>
                                <td class="px-4 py-3 text-muted" x-text="$date(s.joinedAt)"></td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button type="button" x-show="s.status !== 'ativo'" @click="approve(s)"
                                            class="rounded-lg bg-success-50 px-3 py-1.5 text-xs font-medium text-success-700 hover:bg-success-100 dark:bg-success-500/15" x-text="$t('sellers.approve')"></button>
                                        <button type="button" x-show="s.status === 'ativo'" @click="suspend(s)"
                                            class="rounded-lg bg-error-50 px-3 py-1.5 text-xs font-medium text-error-600 hover:bg-error-100 dark:bg-error-500/15" x-text="$t('sellers.suspend')"></button>
                                        <button type="button" @click="openCommission(s)"
                                            class="flex h-8 w-8 items-center justify-center rounded-lg text-muted hover:bg-gray-100 hover:text-brand-600 dark:hover:bg-gray-800" :title="$t('sellers.setCommission')"><x-icon name="dollar" :size="16" /></button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Commission modal --}}
        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="modalOpen = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="modalOpen = false"></div>
            <div class="surface-card relative w-full max-w-sm rounded-2xl border p-6 shadow-theme-xl" x-transition>
                <template x-if="store">
                    <div>
                        <h2 class="text-lg font-semibold text-heading" x-text="$t('sellers.commissionTitle', { name: store.name })"></h2>
                        <label class="mt-5 mb-1.5 block text-sm font-medium text-body" x-text="$t('sellers.commissionLabel')"></label>
                        <div class="flex items-center gap-2">
                            <input type="number" min="0" max="100" x-model.number="commission" class="h-10 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none dark:bg-gray-900" />
                            <span class="text-sm font-medium text-muted">%</span>
                        </div>
                        <div class="mt-5 flex justify-end gap-2">
                            <button type="button" @click="modalOpen = false" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                            <button type="button" @click="saveCommission()" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function sellersView() {
                return {
                    modalOpen: false, storeId: null, commission: 0,
                    get store() { return $store.shop.storeById(this.storeId); },
                    approve(s) { $store.shop.approveSeller(s.id); $store.ui.notifySuccess($t('sellers.approved', { name: s.name })); },
                    suspend(s) { $store.shop.suspendSeller(s.id); $store.ui.notifyWarning($t('sellers.suspended', { name: s.name })); },
                    openCommission(s) { this.storeId = s.id; this.commission = s.commission; this.modalOpen = true; },
                    saveCommission() { $store.shop.setCommission(this.storeId, this.commission); $store.ui.notifySuccess($t('sellers.commissionSaved')); this.modalOpen = false; },
                };
            }
        </script>
    @endpush
</x-layout.app>
