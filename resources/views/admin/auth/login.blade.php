<!DOCTYPE html>
<html lang="en" class="h-full bg-navy-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign In — {{ setting('company_name', 'Borderless Priority Tours') }} Admin</title>
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="min-h-screen bg-navy-950 font-sans text-white flex flex-col justify-center py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    {{-- Ambient luxury radial accents --}}
    <div class="pointer-events-none absolute -top-40 -left-40 w-96 h-96 rounded-full bg-royal-600/20 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-40 -right-40 w-96 h-96 rounded-full bg-turquoise-500/15 blur-3xl"></div>

    <div class="sm:mx-auto sm:w-full sm:max-w-md relative z-10">
        <div class="flex flex-col items-center text-center">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-gold-400/30 via-gold-500/15 to-turquoise-500/20 ring-1 ring-gold-400/45 flex items-center justify-center text-gold-300 font-display font-bold text-2xl shadow-lg mb-4">
                B
            </div>
            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-turquoise-400">
                Executive Suite
            </p>
            <h1 class="mt-1.5 font-display text-2xl sm:text-3xl font-semibold text-white tracking-tight">
                {{ setting('company_name', 'Borderless Priority Tours') }}
            </h1>
            <p class="mt-1.5 text-sm text-navy-200">
                Sign in to manage tours, visa services, enquiries and editorial content.
            </p>
        </div>

        <div class="mt-8 bg-white text-navy-950 py-8 px-6 sm:px-9 shadow-2xl rounded-3xl border border-white/10">
            @if(session('success'))
                <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-3.5 py-2.5 text-xs font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 px-3.5 py-2.5 text-xs font-medium text-rose-800">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                        Email Address
                    </label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        autocomplete="email"
                        required
                        autofocus
                        value="{{ old('email') }}"
                        placeholder="you@borderlessptours.com"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-navy-950 focus:outline-none focus:ring-2 focus:ring-royal-500/30 focus:border-royal-500"
                    >
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                        Password
                    </label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        required
                        placeholder="••••••••••••"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-navy-950 focus:outline-none focus:ring-2 focus:ring-royal-500/30 focus:border-royal-500"
                    >
                </div>

                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer select-none">
                        <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-royal-600 focus:ring-royal-500">
                        <span>Keep me signed in</span>
                    </label>
                    <a href="{{ url('/') }}" class="text-xs font-semibold text-royal-600 hover:text-royal-700">
                        Return to website
                    </a>
                </div>

                <button
                    type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-semibold text-sm px-4 py-3 shadow-sm transition-colors cursor-pointer"
                >
                    <i data-lucide="lock" class="w-4 h-4"></i>
                    <span>Sign In to Admin Suite</span>
                </button>
            </form>
        </div>
    </div>
</body>
</html>
