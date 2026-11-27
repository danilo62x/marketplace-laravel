<x-layout.app :pageTitle="$pageTitle ?? null">
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    <div x-data="{
        get metrics() { return window.mkHelpers.computeMetrics($store.shop.orders, $store.shop.payouts); },
        get recentOrders() { return [...$store.shop.orders].sort((a, b) => b.date.localeCompare(a.date)).slice(0, 6); },
        get pendingPayouts() { return window.mkHelpers.payoutsBySeller($store.shop.payouts.filter(p => p.status === 'pendente')).slice(0, 5); },
    }">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('dashboard.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('dashboard.welcome', { name: $store.auth.user?.name || '' })"></p>
        </div>

        {{-- KPIs --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <x-ui.stats-card titleKey="dashboard.kpis.sales" value="$currency(metrics.sales)" icon="dollar" accent="brand" trend="up" trendValue="12%" />
            <x-ui.stats-card titleKey="dashboard.kpis.commission" value="$currency(metrics.commission)" icon="trending-up" accent="success" trend="up" trendValue="8%" />
            <x-ui.stats-card titleKey="dashboard.kpis.orders" value="metrics.orders" icon="cart" accent="info" trend="up" trendValue="5%" />
            <x-ui.stats-card titleKey="dashboard.kpis.toPayout" value="$currency(metrics.toPayout)" icon="dollar" accent="warning" />
        </div>

        {{-- Charts: sales area + top stores donut --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.salesTitle')"></h3>
                <div class="mt-4" x-data="salesChart()" x-init="render()" x-ref="el"></div>
            </div>
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.topStoresTitle')"></h3>
                <div class="mt-4" x-data="storesChart()" x-init="render()" x-ref="el"></div>
            </div>
        </div>

        {{-- Top products + recent orders --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.topProductsTitle')"></h3>
                <ul class="mt-4 space-y-4">
                    <template x-for="(rp, i) in window.mkHelpers.topProducts($store.shop.orders, 5)" :key="rp.productId">
                        <li class="flex items-center gap-3">
                            <span class="text-sm font-bold text-muted" x-text="i + 1"></span>
                            <div class="flex-1">
                                <p class="line-clamp-1 text-sm font-medium text-heading" x-text="rp.name"></p>
                                <p class="text-xs text-muted" x-text="$t('dashboard.unitsSold', { count: rp.units })"></p>
                            </div>
                            <span class="text-sm font-semibold text-brand-600 dark:text-brand-400" x-text="$compact(rp.revenue)"></span>
                        </li>
                    </template>
                </ul>
            </div>

            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.recentOrders')"></h3>
                    <a href="{{ route('app.orders') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
                </div>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-themed text-muted">
                                <th class="pb-2 pr-4 font-medium" x-text="$t('orders.columns.id')"></th>
                                <th class="pb-2 pr-4 font-medium" x-text="$t('orders.columns.buyer')"></th>
                                <th class="pb-2 pr-4 font-medium" x-text="$t('orders.columns.status')"></th>
                                <th class="pb-2 text-right font-medium" x-text="$t('orders.columns.total')"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="o in recentOrders" :key="o.id">
                                <tr class="border-b border-themed last:border-0">
                                    <td class="py-3 pr-4 font-medium text-heading" x-text="o.id"></td>
                                    <td class="py-3 pr-4 text-muted" x-text="o.buyer"></td>
                                    <td class="py-3 pr-4"><x-mk.status-pill kind="order" status="o.status" /></td>
                                    <td class="py-3 text-right font-semibold text-heading" x-text="$currency(o.total)"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Pending payouts --}}
        <div class="mt-5 surface-card rounded-2xl border p-5">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.pendingPayouts')"></h3>
                <a href="{{ route('app.payouts') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
            </div>
            <ul class="mt-4 divide-y divide-themed">
                <template x-for="p in pendingPayouts" :key="p.id">
                    <li class="flex items-center gap-3 py-3">
                        <img :src="$store.shop.storeById(p.storeId)?.logo" alt="" class="h-9 w-9 rounded-lg object-cover" />
                        <div class="flex-1">
                            <p class="text-sm font-medium text-heading" x-text="$store.shop.storeName(p.storeId)"></p>
                            <p class="text-xs text-muted" x-text="p.period"></p>
                        </div>
                        <span class="text-sm font-semibold text-heading" x-text="$currency(p.amount)"></span>
                    </li>
                </template>
            </ul>
        </div>
    </div>

    @push('scripts')
        <script>
            function chartBase() {
                const dark = Alpine.store('ui').darkMode;
                const fg = dark ? '#98a2b3' : '#667085';
                const grid = dark ? '#1f2937' : '#e4e7ec';
                return {
                    chart: { fontFamily: 'Outfit, sans-serif', foreColor: fg, toolbar: { show: false }, zoom: { enabled: false } },
                    grid: { borderColor: grid, strokeDashArray: 4 },
                    tooltip: { theme: dark ? 'dark' : 'light' },
                    legend: { labels: { colors: fg } },
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 2 },
                };
            }

            function salesChart() {
                return {
                    chart: null,
                    render() {
                        const base = chartBase();
                        const s = window.mkHelpers.salesSeries();
                        this.chart = new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'area', height: 320 },
                            colors: ['#465fff', '#12b76a'],
                            fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.05 } },
                            legend: { ...base.legend, show: true, position: 'top' },
                            xaxis: { categories: s.categories },
                            yaxis: { labels: { formatter: (v) => window.mkHelpers.formatCompact(v) } },
                            series: [
                                { name: $t('dashboard.salesLegend.sales'), data: s.sales },
                                { name: $t('dashboard.salesLegend.commission'), data: s.commission },
                            ],
                        });
                        this.chart.render();
                    },
                };
            }

            function storesChart() {
                return {
                    chart: null,
                    render() {
                        const base = chartBase();
                        const top = window.mkHelpers.topStores(Alpine.store('shop').orders, 5);
                        this.chart = new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'donut', height: 320 },
                            colors: ['#465fff', '#12b76a', '#f79009', '#0ba5ec', '#9b8afb'],
                            labels: top.map(t => t.store.name),
                            legend: { ...base.legend, position: 'bottom' },
                            plotOptions: { pie: { donut: { size: '62%' } } },
                            series: top.map(t => Math.round(t.revenue)),
                        });
                        this.chart.render();
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
