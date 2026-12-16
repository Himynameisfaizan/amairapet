@extends('admin.layouts.app')

@section('title', 'Profile & Security')
@section('page_title', 'Profile & Account Security')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Profile Details Form --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
            <h2 class="text-base font-semibold text-slate-900">Admin Profile</h2>
            <p class="mt-1 text-xs text-slate-500">Apna naam, username, email, phone aur profile photo update karein.</p>

            <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $admin->name) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Username</label>
                        <input type="text" name="username" value="{{ old('username', $admin->username) }}"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $admin->phone) }}"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $admin->email) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Profile Avatar (JPG, PNG, WEBP — max 3MB)</label>
                    <input type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp"
                           class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-xl file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="rounded-xl bg-indigo-600 hover:bg-indigo-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors cursor-pointer">
                        Save Profile
                    </button>
                </div>
            </form>
        </div>

        {{-- Password Hardening Form --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
            <h2 class="text-base font-semibold text-slate-900">Change Password</h2>
            <p class="mt-1 text-xs text-slate-500">Minimum 8 characters — uppercase, lowercase, number aur special symbol zaroori hai.</p>

            <form method="POST" action="{{ route('admin.profile.password') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Current Password</label>
                    <input type="password" name="current_password" required autocomplete="current-password"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">New Password</label>
                    <input type="password" name="password" required autocomplete="new-password"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Confirm New Password</label>
                    <input type="password" name="password_confirmation" required autocomplete="new-password"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="rounded-xl bg-slate-900 hover:bg-slate-800 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors cursor-pointer">
                        Update Password
                    </button>
                </div>
            </form>

            {{-- Security Summary Box --}}
            <div class="mt-6 rounded-xl bg-slate-50 border border-slate-200 p-4 text-xs text-slate-600 space-y-1.5">
                <p><span class="font-semibold text-slate-800">Role:</span> {{ strtoupper($admin->role ?? 'admin') }}</p>
                <p><span class="font-semibold text-slate-800">Account Status:</span> <span class="text-emerald-700 font-semibold">{{ ucfirst($admin->status) }}</span></p>
                <p><span class="font-semibold text-slate-800">Last Password Change:</span> {{ $admin->password_changed_at ? $admin->password_changed_at->format('d M Y, h:i A') : 'Not recorded' }}</p>
                <p><span class="font-semibold text-slate-800">Last Login IP:</span> <span class="font-mono">{{ $admin->last_login_ip ?? request()->ip() }}</span></p>
            </div>
        </div>
    </div>
@endsection
