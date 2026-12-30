@extends('layouts.admin')

@section('title', 'My Profile')
@section('heading', 'Account & Security')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Summary Card --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs h-fit">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-navy-950 text-gold-300 font-display font-bold text-2xl flex items-center justify-center">
                    {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h2 class="font-display text-lg font-semibold text-navy-950">{{ $user->name }}</h2>
                    <p class="text-xs text-slate-500">{{ $user->email }}</p>
                    <span class="mt-1.5 inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-royal-50 text-royal-700">
                        <i data-lucide="shield-check" class="w-3 h-3"></i>
                        {{ $user->role?->name ?? 'Administrator' }}
                    </span>
                </div>
            </div>

            <dl class="mt-6 pt-5 border-t border-slate-100 space-y-3 text-xs">
                <div class="flex justify-between">
                    <dt class="text-slate-500">Last Sign-In</dt>
                    <dd class="font-medium text-navy-900">{{ $user->last_login_at?->format('d M Y, H:i') ?? 'Current session' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-500">Last IP Address</dt>
                    <dd class="font-mono text-navy-900">{{ $user->last_login_ip ?? request()->ip() }}</dd>
                </div>
            </dl>
        </div>

        {{-- Profile & Password Forms --}}
        <div class="lg:col-span-2 space-y-6">
            <form method="POST" action="{{ route('admin.profile.update') }}" class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <h3 class="font-display text-base font-semibold text-navy-950">Profile Details</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Update your display name, email address and contact phone.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Full Name</label>
                        <input id="name" type="text" name="name" required value="{{ old('name', $user->name) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-navy-950 focus:outline-none focus:ring-2 focus:ring-royal-500/30 focus:border-royal-500">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Email Address</label>
                        <input id="email" type="email" name="email" required value="{{ old('email', $user->email) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-navy-950 focus:outline-none focus:ring-2 focus:ring-royal-500/30 focus:border-royal-500">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Phone Number</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="+234 701 444 1488" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-navy-950 focus:outline-none focus:ring-2 focus:ring-royal-500/30 focus:border-royal-500">
                    </div>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white text-sm font-semibold shadow-2xs transition-colors cursor-pointer">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>Save Profile</span>
                    </button>
                </div>
            </form>

            <form method="POST" action="{{ route('admin.profile.password') }}" class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <h3 class="font-display text-base font-semibold text-navy-950">Change Password</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Choose a strong password of at least 10 characters.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="current_password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Current Password</label>
                        <input id="current_password" type="password" name="current_password" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-navy-950 focus:outline-none focus:ring-2 focus:ring-royal-500/30 focus:border-royal-500">
                    </div>

                    <div>
                        <label for="new_password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">New Password</label>
                        <input id="new_password" type="password" name="password" required minlength="10" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-navy-950 focus:outline-none focus:ring-2 focus:ring-royal-500/30 focus:border-royal-500">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Confirm New Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required minlength="10" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-navy-950 focus:outline-none focus:ring-2 focus:ring-royal-500/30 focus:border-royal-500">
                    </div>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-navy-950 hover:bg-navy-800 text-white text-sm font-semibold shadow-2xs transition-colors cursor-pointer">
                        <i data-lucide="key" class="w-4 h-4"></i>
                        <span>Update Password</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
