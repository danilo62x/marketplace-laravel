<x-layout.blank :pageTitle="null">
    <x-ui.auth-shell titleKey="auth.loginTitle" subtitleKey="auth.loginSubtitle">
        @if ($errors->has('global'))
            <div class="mb-4 rounded-lg border border-error-200 bg-error-50 px-4 py-3 text-sm text-error-600 dark:border-error-500/30 dark:bg-error-500/10" x-text="$t('auth.loginError')"></div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" class="space-y-4"
            x-data="{ email: 'vendedor@market.com', password: 'demo123', show: false }">
            @csrf
            <input type="hidden" name="redirect" value="{{ request('redirect') }}" />

            <div>
                <label class="mb-1.5 block text-sm font-medium text-body" x-text="$t('auth.email')"></label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="mail" :size="18" /></span>
                    <input type="email" name="email" x-model="email" required
                        class="h-11 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-body" x-text="$t('auth.password')"></label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="lock" :size="18" /></span>
                    <input :type="show ? 'text' : 'password'" name="password" x-model="password" required
                        class="h-11 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-10 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                    <button type="button" @click="show = !show" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-body">
                        <template x-if="!show"><x-icon name="eye" :size="18" /></template>
                        <template x-if="show"><x-icon name="eye-off" :size="18" /></template>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2 text-muted">
                    <input type="checkbox" class="h-4 w-4 rounded border-themed text-brand-500 focus-ring" /> <span x-text="$t('auth.remember')"></span>
                </label>
                <a href="#" class="font-medium text-brand-600 hover:text-brand-700" x-text="$t('auth.forgot')"></a>
            </div>

            <button type="submit" @click="$store.auth.setUser({ id: 1, name: email.split('@')[0], email, role: 'Vendedor', store: 'TechnoHub' })"
                class="flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-semibold text-white transition hover:bg-brand-600">
                <span x-text="$t('auth.loginCta')"></span>
            </button>
        </form>

        <div class="mt-5 rounded-lg border border-brand-200 bg-brand-50 p-3 text-xs dark:border-brand-500/30 dark:bg-brand-500/10">
            <p class="font-semibold text-brand-700 dark:text-brand-400" x-text="$t('auth.demoTitle')"></p>
            <p class="mt-1 text-muted">vendedor@market.com · demo123</p>
            <p class="mt-0.5 text-muted" x-text="$t('auth.demoHint')"></p>
        </div>

        <x-slot:footer>
            <span x-text="$t('auth.noAccount')"></span>
            <a href="{{ route('register') }}" class="font-medium text-brand-600 hover:text-brand-700" x-text="$t('auth.registerCta')"></a>
        </x-slot:footer>
    </x-ui.auth-shell>
</x-layout.blank>
