<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="{
        tab: 'profile',
        profile: { name: $store.auth.user?.name || '', email: $store.auth.user?.email || '', role: $store.auth.user?.role || 'Vendedor' },
        store: { name: 'TechnoHub', tagline: 'Gadgets e eletrônicos premium', location: 'São Paulo, SP', description: '' },
        notif: { orders: true, payouts: true, reviews: true, marketing: false },
        comm: { alerts: true, autoPayout: false },
        saveProfile() { $store.auth.updateProfile({ name: this.profile.name, email: this.profile.email }); $store.ui.notifySuccess($t('settings.profile.saved')); },
    }">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('settings.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('settings.subtitle')"></p>
        </div>

        {{-- Tabs --}}
        <div class="mb-6 flex flex-wrap gap-1 border-b border-themed">
            @foreach (['profile', 'store', 'commissions', 'notifications'] as $t)
                <button type="button" @click="tab = '{{ $t }}'"
                    class="border-b-2 px-4 py-2.5 text-sm font-medium transition"
                    :class="tab === '{{ $t }}' ? 'border-brand-500 text-brand-600' : 'border-transparent text-muted hover:text-body'"
                    x-text="$t('settings.tabs.{{ $t }}')"></button>
            @endforeach
        </div>

        {{-- Profile --}}
        <div x-show="tab === 'profile'" class="surface-card max-w-2xl rounded-2xl border p-6">
            <div class="flex items-center gap-4">
                <span class="flex h-16 w-16 items-center justify-center rounded-full bg-brand-500 text-xl font-semibold text-white" x-text="(profile.name || '?').slice(0,1).toUpperCase()"></span>
                <button type="button" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('settings.profile.changePhoto')"></button>
            </div>
            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-body" x-text="$t('settings.profile.name')"></label>
                    <input type="text" x-model="profile.name" class="h-10 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none dark:bg-gray-900" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-body" x-text="$t('settings.profile.email')"></label>
                    <input type="email" x-model="profile.email" class="h-10 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none dark:bg-gray-900" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-body" x-text="$t('settings.profile.role')"></label>
                    <input type="text" x-model="profile.role" disabled class="h-10 w-full rounded-lg border border-themed bg-gray-100 px-3 text-sm text-muted outline-none dark:bg-gray-800" />
                </div>
            </div>
            <div class="mt-6">
                <button type="button" @click="saveProfile()" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('settings.profile.save')"></button>
            </div>
        </div>

        {{-- Store --}}
        <div x-show="tab === 'store'" x-cloak class="surface-card max-w-2xl rounded-2xl border p-6">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-body" x-text="$t('settings.store.name')"></label>
                    <input type="text" x-model="store.name" class="h-10 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none dark:bg-gray-900" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-body" x-text="$t('settings.store.location')"></label>
                    <input type="text" x-model="store.location" class="h-10 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none dark:bg-gray-900" />
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1.5 block text-sm font-medium text-body" x-text="$t('settings.store.tagline')"></label>
                    <input type="text" x-model="store.tagline" class="h-10 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none dark:bg-gray-900" />
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1.5 block text-sm font-medium text-body" x-text="$t('settings.store.description')"></label>
                    <textarea x-model="store.description" rows="3" class="w-full rounded-lg border border-themed bg-gray-50 px-3 py-2 text-sm text-body outline-none dark:bg-gray-900"></textarea>
                </div>
            </div>
            <div class="mt-6">
                <button type="button" @click="$store.ui.notifySuccess($t('settings.store.saved'))" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
            </div>
        </div>

        {{-- Commissions --}}
        <div x-show="tab === 'commissions'" x-cloak class="surface-card max-w-2xl rounded-2xl border p-6">
            <div class="rounded-xl bg-brand-50 p-5 dark:bg-brand-500/10">
                <p class="text-sm text-muted" x-text="$t('settings.commissions.currentRate')"></p>
                <p class="mt-1 text-3xl font-bold text-brand-600 dark:text-brand-400">12%</p>
                <p class="mt-1 text-xs text-muted" x-text="$t('settings.commissions.desc')"></p>
            </div>
            <div class="mt-6 space-y-4">
                <label class="flex items-center justify-between gap-4">
                    <span><span class="block text-sm font-medium text-heading" x-text="$t('settings.commissions.alerts')"></span><span class="block text-xs text-muted" x-text="$t('settings.commissions.alertsDesc')"></span></span>
                    <button type="button" @click="comm.alerts = !comm.alerts" class="relative h-6 w-11 rounded-full transition" :class="comm.alerts ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-700'"><span class="absolute top-0.5 h-5 w-5 rounded-full bg-white transition-all" :class="comm.alerts ? 'left-5.5' : 'left-0.5'" :style="comm.alerts ? 'left:1.375rem' : 'left:0.125rem'"></span></button>
                </label>
                <label class="flex items-center justify-between gap-4">
                    <span><span class="block text-sm font-medium text-heading" x-text="$t('settings.commissions.autoPayout')"></span><span class="block text-xs text-muted" x-text="$t('settings.commissions.autoPayoutDesc')"></span></span>
                    <button type="button" @click="comm.autoPayout = !comm.autoPayout" class="relative h-6 w-11 rounded-full transition" :class="comm.autoPayout ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-700'"><span class="absolute top-0.5 h-5 w-5 rounded-full bg-white transition-all" :style="comm.autoPayout ? 'left:1.375rem' : 'left:0.125rem'"></span></button>
                </label>
            </div>
            <div class="mt-6">
                <button type="button" @click="$store.ui.notifySuccess($t('common.saved'))" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
            </div>
        </div>

        {{-- Notifications --}}
        <div x-show="tab === 'notifications'" x-cloak class="surface-card max-w-2xl rounded-2xl border p-6">
            <div class="space-y-4">
                @foreach (['orders', 'payouts', 'reviews', 'marketing'] as $key)
                    <label class="flex items-center justify-between gap-4">
                        <span>
                            <span class="block text-sm font-medium text-heading" x-text="$t('settings.notifications.{{ $key }}')"></span>
                            <span class="block text-xs text-muted" x-text="$t('settings.notifications.{{ $key }}Desc')"></span>
                        </span>
                        <button type="button" @click="notif.{{ $key }} = !notif.{{ $key }}" class="relative h-6 w-11 rounded-full transition" :class="notif.{{ $key }} ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-700'">
                            <span class="absolute top-0.5 h-5 w-5 rounded-full bg-white transition-all" :style="notif.{{ $key }} ? 'left:1.375rem' : 'left:0.125rem'"></span>
                        </button>
                    </label>
                @endforeach
            </div>
            <div class="mt-6">
                <button type="button" @click="$store.ui.notifySuccess($t('settings.notifications.saved'))" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
            </div>
        </div>
    </div>
</x-layout.app>
