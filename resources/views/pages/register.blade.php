<x-layout.blank :pageTitle="null">
    <x-ui.auth-shell titleKey="auth.registerTitle" subtitleKey="auth.registerSubtitle">
        <form method="POST" action="{{ route('register.submit') }}" class="space-y-4"
            x-data="{ name: '', email: '', password: '', agree: false, show: false }">
            @csrf

            <div>
                <label class="mb-1.5 block text-sm font-medium text-body" x-text="$t('auth.name')"></label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="user" :size="18" /></span>
                    <input type="text" name="name" x-model="name" required minlength="2"
                        class="h-11 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                </div>
                @error('name')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-body" x-text="$t('auth.email')"></label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="mail" :size="18" /></span>
                    <input type="email" name="email" x-model="email" required
                        class="h-11 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                </div>
                @error('email')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-body" x-text="$t('auth.password')"></label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="lock" :size="18" /></span>
                    <input :type="show ? 'text' : 'password'" name="password" x-model="password" required minlength="6"
                        class="h-11 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-10 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                    <button type="button" @click="show = !show" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-body">
                        <template x-if="!show"><x-icon name="eye" :size="18" /></template>
                        <template x-if="show"><x-icon name="eye-off" :size="18" /></template>
                    </button>
                </div>
                @error('password')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
            </div>
            <input type="hidden" name="password_confirmation" :value="password" />

            <label class="flex items-start gap-2 text-sm text-muted">
                <input type="checkbox" x-model="agree" required class="mt-0.5 h-4 w-4 rounded border-themed text-brand-500 focus-ring" />
                <span x-text="$t('auth.agree')"></span>
            </label>

            <button type="submit" :disabled="!agree"
                @click="$store.auth.setUser({ id: 1, name, email, role: 'Vendedor', store: '' })"
                class="flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-semibold text-white transition hover:bg-brand-600 disabled:opacity-50">
                <span x-text="$t('auth.registerCta')"></span>
            </button>
        </form>

        <x-slot:footer>
            <span x-text="$t('auth.hasAccount')"></span>
            <a href="{{ route('login') }}" class="font-medium text-brand-600 hover:text-brand-700" x-text="$t('auth.loginCta')"></a>
        </x-slot:footer>
    </x-ui.auth-shell>
</x-layout.blank>
