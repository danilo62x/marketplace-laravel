<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="myProducts()">
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-heading" x-text="$t('myProducts.title')"></h1>
                <p class="mt-1 text-sm text-muted" x-text="$t('myProducts.subtitle', { count: rows.length })"></p>
            </div>
            <button type="button" @click="openCreate()"
                class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                <x-icon name="plus" :size="16" /> <span x-text="$t('myProducts.add')"></span>
            </button>
        </div>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="border-b border-themed p-4">
                <div class="relative max-w-xs">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="search" :size="16" /></span>
                    <input type="search" x-model="query" :placeholder="$t('common.search')"
                        class="h-10 w-full rounded-lg border border-themed bg-gray-50 pl-9 pr-3 text-sm text-body outline-none dark:bg-gray-900" />
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed bg-gray-50 text-muted dark:bg-gray-900/40">
                            <th class="px-4 py-3 font-medium" x-text="$t('myProducts.columns.product')"></th>
                            <th class="px-4 py-3 font-medium" x-text="$t('myProducts.columns.category')"></th>
                            <th class="px-4 py-3 font-medium" x-text="$t('myProducts.columns.price')"></th>
                            <th class="px-4 py-3 font-medium" x-text="$t('myProducts.columns.stock')"></th>
                            <th class="px-4 py-3 font-medium" x-text="$t('myProducts.columns.sales')"></th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="p in filtered" :key="p.id">
                            <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-gray-800/40">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <img :src="window.mkHelpers.productImage(p.photo, 0)" alt="" class="h-10 w-10 rounded-lg object-cover" />
                                        <span class="line-clamp-1 font-medium text-heading" x-text="p.name"></span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-muted" x-text="$store.shop.categoryName(p.categoryId)"></td>
                                <td class="px-4 py-3 font-medium text-heading" x-text="$currency(p.price)"></td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-medium"
                                        :class="p.stock > 10 ? 'bg-success-50 text-success-700 dark:bg-success-500/15' : p.stock > 0 ? 'bg-warning-50 text-warning-700 dark:bg-warning-500/15' : 'bg-error-50 text-error-600 dark:bg-error-500/15'"
                                        x-text="p.stock"></span>
                                </td>
                                <td class="px-4 py-3 text-muted" x-text="p.sales"></td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <button type="button" @click="openEdit(p)" class="flex h-8 w-8 items-center justify-center rounded-lg text-muted hover:bg-gray-100 hover:text-brand-600 dark:hover:bg-gray-800"><x-icon name="edit" :size="16" /></button>
                                        <button type="button" @click="remove(p)" class="flex h-8 w-8 items-center justify-center rounded-lg text-muted hover:bg-error-50 hover:text-error-500 dark:hover:bg-error-500/10"><x-icon name="trash" :size="16" /></button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
                <template x-if="filtered.length === 0">
                    <p class="py-12 text-center text-sm text-muted" x-text="$t('common.noResults')"></p>
                </template>
            </div>
        </div>

        {{-- Create/Edit modal --}}
        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="modalOpen = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="modalOpen = false"></div>
            <div class="surface-card relative w-full max-w-lg rounded-2xl border p-6 shadow-theme-xl" x-transition>
                <h2 class="text-lg font-semibold text-heading" x-text="form.id ? $t('myProducts.editTitle') : $t('myProducts.addTitle')"></h2>
                <form @submit.prevent="save()" class="mt-5 space-y-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-body" x-text="$t('myProducts.form.name')"></label>
                        <input type="text" x-model="form.name" class="h-10 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none dark:bg-gray-900" />
                        <p x-show="errors.name" class="mt-1 text-xs text-error-500" x-text="$t('myProducts.errors.name')"></p>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-body" x-text="$t('myProducts.form.description')"></label>
                        <textarea x-model="form.description" rows="2" class="w-full rounded-lg border border-themed bg-gray-50 px-3 py-2 text-sm text-body outline-none dark:bg-gray-900"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-body" x-text="$t('myProducts.form.category')"></label>
                            <select x-model.number="form.categoryId" class="h-10 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none dark:bg-gray-900">
                                <template x-for="c in $store.shop.categories" :key="c.id"><option :value="c.id" x-text="c.name"></option></template>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-body" x-text="$t('myProducts.form.stock')"></label>
                            <input type="number" min="0" x-model.number="form.stock" class="h-10 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none dark:bg-gray-900" />
                            <p x-show="errors.stock" class="mt-1 text-xs text-error-500" x-text="$t('myProducts.errors.stock')"></p>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-body" x-text="$t('myProducts.form.price')"></label>
                            <input type="number" step="0.01" min="0" x-model.number="form.price" class="h-10 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none dark:bg-gray-900" />
                            <p x-show="errors.price" class="mt-1 text-xs text-error-500" x-text="$t('myProducts.errors.price')"></p>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-body" x-text="$t('myProducts.form.priceOld')"></label>
                            <input type="number" step="0.01" min="0" x-model.number="form.priceOld" class="h-10 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none dark:bg-gray-900" />
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="modalOpen = false" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                        <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function myProducts() {
                const STORE_ID = 1; // demo seller's store (TechnoHub)
                return {
                    query: '',
                    modalOpen: false,
                    errors: {},
                    form: {},
                    get rows() { return $store.shop.products.filter(p => p.storeId === STORE_ID); },
                    get filtered() {
                        const q = this.query.trim().toLowerCase();
                        if (!q) return this.rows;
                        return this.rows.filter(p => p.name.toLowerCase().includes(q));
                    },
                    blank() { return { id: null, name: '', description: '', categoryId: $store.shop.categories[0]?.id || 1, price: 0, priceOld: null, stock: 0 }; },
                    openCreate() { this.form = this.blank(); this.errors = {}; this.modalOpen = true; },
                    openEdit(p) { this.form = { ...p }; this.errors = {}; this.modalOpen = true; },
                    validate() {
                        this.errors = {};
                        if (!this.form.name || this.form.name.trim().length < 2) this.errors.name = true;
                        if (!(this.form.price > 0)) this.errors.price = true;
                        if (this.form.stock < 0) this.errors.stock = true;
                        return Object.keys(this.errors).length === 0;
                    },
                    save() {
                        if (!this.validate()) return;
                        if (this.form.id) {
                            $store.shop.updateProduct(this.form.id, { ...this.form });
                            $store.ui.notifySuccess($t('myProducts.updated'));
                        } else {
                            $store.shop.addProduct({
                                name: this.form.name, description: this.form.description, storeId: STORE_ID,
                                categoryId: this.form.categoryId, price: this.form.price, priceOld: this.form.priceOld || null,
                                stock: this.form.stock, photo: 'novo-produto', isNew: true, featured: false,
                            });
                            $store.ui.notifySuccess($t('myProducts.created'));
                        }
                        this.modalOpen = false;
                    },
                    remove(p) { $store.shop.removeProduct(p.id); $store.ui.notifyWarning($t('myProducts.removed')); },
                };
            }
        </script>
    @endpush
</x-layout.app>
