<x-layout.public :pageTitle="'404'">
    <div class="mx-auto flex min-h-[60vh] max-w-xl flex-col items-center justify-center px-4 py-20 text-center">
        <p class="text-7xl font-bold text-brand-500">404</p>
        <h1 class="mt-4 text-2xl font-bold text-heading" x-text="$t('notFound.title')"></h1>
        <p class="mt-2 text-sm text-muted" x-text="$t('notFound.desc')"></p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="{{ route('home') }}" class="flex h-11 items-center gap-2 rounded-xl bg-brand-500 px-6 text-sm font-semibold text-white transition hover:bg-brand-600">
                <x-icon name="home" :size="16" /> <span x-text="$t('notFound.home')"></span>
            </a>
            <a href="{{ route('dashboard') }}" class="flex h-11 items-center gap-2 rounded-xl border border-themed px-6 text-sm font-semibold text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                <x-icon name="dashboard" :size="16" /> <span x-text="$t('notFound.dashboard')"></span>
            </a>
        </div>
    </div>
</x-layout.public>
