<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Sign In — {{ config('cms.brand_name') }}</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-full flex items-center justify-center px-4 py-10 bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950 font-sans antialiased">
    <div class="w-full max-w-md">
        {{-- Brand Badge --}}
        <div class="text-center mb-8">
            <div class="mx-auto h-12 w-12 rounded-2xl bg-indigo-600 text-white font-bold text-lg flex items-center justify-center shadow-lg shadow-indigo-500/30 mb-3">
                {{ strtoupper(substr(config('cms.brand_name', 'CMS'), 0, 2)) }}
            </div>
            <h1 class="text-2xl font-bold text-white tracking-tight">{{ config('cms.brand_name') }}</h1>
            <p class="mt-1 text-sm text-slate-400">Secure Admin Console &bull; Authorized Personnel Only</p>
        </div>

        {{-- Login Card --}}
        <div class="rounded-3xl border border-slate-800 bg-white p-6 sm:p-8 shadow-2xl">
            <x-admin.alert />

            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-5" x-data="{ showPwd: false, submitting: false }" @submit="submitting = true">
                @csrf

                <div>
                    <label for="login" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Email or Username
                    </label>
                    <input id="login"
                           name="login"
                           type="text"
                           value="{{ old('login') }}"
                           required
                           autofocus
                           autocomplete="username"
                           placeholder="admin@example.com"
                           class="w-full rounded-xl border border-slate-300 bg-slate-50/60 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <input id="password"
                               name="password"
                               :type="showPwd ? 'text' : 'password'"
                               required
                               autocomplete="current-password"
                               placeholder="••••••••••••"
                               class="w-full rounded-xl border border-slate-300 bg-slate-50/60 px-4 py-2.5 pr-11 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                        <button type="button"
                                @click="showPwd = !showPwd"
                                class="absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400 hover:text-slate-700"
                                :aria-label="showPwd ? 'Hide password' : 'Show password'">
                            <svg x-show="!showPwd" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <svg x-show="showPwd" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <span>Keep me signed in</span>
                    </label>
                    <span class="text-xs text-slate-400">Brute-force protected</span>
                </div>

                <button type="submit"
                        :disabled="submitting"
                        class="w-full rounded-xl bg-indigo-600 hover:bg-indigo-700 disabled:opacity-60 px-4 py-3 text-sm font-semibold text-white shadow-sm transition-colors cursor-pointer">
                    <span x-show="!submitting">Sign In to Admin Panel</span>
                    <span x-show="submitting" x-cloak>Verifying credentials...</span>
                </button>
            </form>
        </div>

        <p class="mt-6 text-center text-xs text-slate-500">
            Protected with Rate Limiting, Session Hardening &amp; Audit Logging.
        </p>
    </div>
</body>
</html>
