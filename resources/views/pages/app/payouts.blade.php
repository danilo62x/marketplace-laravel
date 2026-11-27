<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="{
        get rows() { return window.mkHelpers.payoutsBySeller($store.shop.payouts); },
        get totals() {
            return this.rows.reduce((acc, p) => {
                acc.sales += p.sales; acc.commission += p.commission;
                if (p.status === 'pendente') acc.pending += p.amount;
                return acc;
            }, { sales: 0, commission: 0, pending: 0 });
        }
    }">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('payouts.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('payouts.subtitle')"></p>
        </div>

        {{-- Totals --}}
        <div class="mb-5 grid grid-cols-1 gap-5 sm:grid-cols-3">
            <x-ui.stats-card titleKey="payouts.totalSales" value="$currency(totals.sales)" icon="dollar" accent="brand" />
            <x-ui.stats-card titleKey="payouts.totalCommission" value="$currency(totals.commission)" icon="trending-up" accent="success" />
            <x-ui.stats-card titleKey="payouts.totalPending" value="$currency(totals.pending)" icon="dollar" accent="warning" />
        </div>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed bg-gray-50 text-muted dark:bg-gray-900/40">
                            <th class="px-4 py-3 font-medium" x-text="$t('payouts.columns.store')"></th>
                            <th class="px-4 py-3 font-medium" x-text="$t('payouts.columns.period')"></th>
                            <th class="px-4 py-3 font-medium" x-text="$t('payouts.columns.sales')"></th>
                            <th class="px-4 py-3 font-medium" x-text="$t('payouts.columns.commission')"></th>
                            <th class="px-4 py-3 font-medium" x-text="$t('payouts.columns.amount')"></th>
                            <th class="px-4 py-3 font-medium" x-text="$t('payouts.columns.status')"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="p in rows" :key="p.id">
                            <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-gray-800/40">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <img :src="$store.shop.storeById(p.storeId)?.logo" alt="" class="h-9 w-9 rounded-lg object-cover" />
                                        <span class="font-medium text-heading" x-text="$store.shop.storeName(p.storeId)"></span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-muted" x-text="p.period"></td>
                                <td class="px-4 py-3 text-muted" x-text="$currency(p.sales)"></td>
                                <td class="px-4 py-3 text-muted" x-text="$currency(p.commission)"></td>
                                <td class="px-4 py-3 font-semibold text-heading" x-text="$currency(p.amount)"></td>
                                <td class="px-4 py-3"><x-mk.status-pill kind="payout" status="p.status" /></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout.app>
