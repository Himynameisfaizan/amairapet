<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LoginRequest;
use App\Models\Admin;
use App\Models\AdminAuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('admin.auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $admin = $request->authenticate();

        return redirect()
            ->intended(route('admin.dashboard'))
            ->with('success', "Welcome back, {$admin->name}!");
    }

    public function logout(Request $request): RedirectResponse
    {
        $adminId = Auth::guard('admin')->id();

        if ($adminId) {
            AdminAuditLog::record('logout', $adminId, Admin::class, $adminId);
        }

        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('success', 'Aap safely logout ho gaye hain.');
    }
}
