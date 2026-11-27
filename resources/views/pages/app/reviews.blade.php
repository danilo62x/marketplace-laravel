<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="reviewsView()">
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-heading" x-text="$t('reviews.title')"></h1>
                <p class="mt-1 text-sm text-muted" x-text="$t('reviews.subtitle', { count: $store.shop.reviews.length })"></p>
            </div>
            <div class="inline-flex rounded-lg border border-themed p-0.5">
                <button type="button" @click="filter = 'all'" class="rounded-md px-3 py-1.5 text-sm font-medium transition" :class="filter === 'all' ? 'bg-brand-500 text-white' : 'text-body'" x-text="$t('reviews.filter.all')"></button>
                <button type="button" @click="filter = 'pending'" class="rounded-md px-3 py-1.5 text-sm font-medium transition" :class="filter === 'pending' ? 'bg-brand-500 text-white' : 'text-body'" x-text="$t('reviews.filter.pending')"></button>
            </div>
        </div>

        <div class="space-y-4">
            <template x-for="r in filtered" :key="r.id">
                <div class="surface-card rounded-2xl border p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <img :src="`https://images.unsplash.com/photo-${['1500648767791-00dcc994a43e','1494790108377-be9c29b29330','1507003211169-0a1dd7228f2d','1438761681033-6461ffad8d80','1633332755192-727a05c4013d','1573496359142-b8d87734a5a2'][r.id % 6]}?w=80&h=80&fit=crop&q=70&auto=format`" alt="" class="h-10 w-10 rounded-full object-cover" />
                            <div>
                                <p class="text-sm font-semibold text-heading" x-text="r.author"></p>
                                <div class="flex items-center gap-2">
                                    <span class="text-warning-400 text-sm" x-text="'★'.repeat(r.rating)"></span>
                                    <span class="text-xs text-muted" x-text="$store.shop.storeName(r.storeId)"></span>
                                </div>
                            </div>
                        </div>
                        <span class="text-xs text-muted" x-text="$date(r.date)"></span>
                    </div>
                    <p class="mt-3 text-sm text-body" x-text="r.comment"></p>

                    <template x-if="r.reply">
                        <div class="mt-3 rounded-xl bg-gray-50 p-3 dark:bg-gray-800">
                            <p class="text-xs font-semibold text-brand-600" x-text="$t('reviews.yourReply')"></p>
                            <p class="mt-1 text-sm text-muted" x-text="r.reply"></p>
                        </div>
                    </template>

                    <template x-if="!r.reply">
                        <div class="mt-3" x-data="{ open: false, text: '' }">
                            <button type="button" x-show="!open" @click="open = true"
                                class="flex items-center gap-2 rounded-lg border border-themed px-3 py-1.5 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800">
                                <x-icon name="message-square" :size="14" /> <span x-text="$t('reviews.reply')"></span>
                            </button>
                            <div x-show="open" x-cloak class="space-y-2">
                                <textarea x-model="text" rows="2" :placeholder="$t('reviews.replyPlaceholder')"
                                    class="w-full rounded-lg border border-themed bg-gray-50 px-3 py-2 text-sm text-body outline-none dark:bg-gray-900"></textarea>
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="open = false" class="rounded-lg border border-themed px-3 py-1.5 text-sm font-medium text-body" x-text="$t('common.cancel')"></button>
                                    <button type="button" @click="reply(r.id, text); open = false"
                                        class="rounded-lg bg-brand-500 px-3 py-1.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('reviews.send')"></button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
            <template x-if="filtered.length === 0">
                <p class="py-12 text-center text-sm text-muted" x-text="$t('common.noResults')"></p>
            </template>
        </div>
    </div>

    @push('scripts')
        <script>
            function reviewsView() {
                return {
                    filter: 'all',
                    get filtered() {
                        const list = [...$store.shop.reviews].sort((a, b) => b.date.localeCompare(a.date));
                        return this.filter === 'pending' ? list.filter(r => !r.reply) : list;
                    },
                    reply(id, text) {
                        if (!text || !text.trim()) return;
                        $store.shop.replyReview(id, text.trim());
                        $store.ui.notifySuccess($t('reviews.replySent'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
