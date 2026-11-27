<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8" x-data="{ query: '' }">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('stores.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('stores.count', { count: {{ count($stores) }} })"></p>
        </div>

        <div class="mb-6 max-w-md">
            <div class="relative">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="search" :size="16" /></span>
                <input type="search" x-model="query" :placeholder="$t('stores.searchPlaceholder')"
                    class="h-10 w-full rounded-lg border border-themed bg-gray-50 pl-9 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($stores as $s)
                <div x-show="!query || @js(mb_strtolower($s['name'])).includes(query.toLowerCase())">
                    <x-mk.store-card :store="$s" />
                </div>
            @endforeach
        </div>
    </div>
</x-layout.public>
