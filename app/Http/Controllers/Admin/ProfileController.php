<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePasswordRequest;
use App\Http\Requests\Admin\UpdateProfileRequest;
use App\Models\Admin;
use App\Models\AdminAuditLog;
use App\Services\SecureUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();

        return view('admin.profile.edit', compact('admin'));
    }

    public function updateProfile(UpdateProfileRequest $request, SecureUploadService $uploader): RedirectResponse
    {
        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();
        $validated = $request->validated();

        $oldValues = $admin->only(['name', 'username', 'email', 'phone']);

        if ($request->hasFile('avatar')) {
            $uploader->deleteFile($admin->avatar);
            $validated['avatar'] = $uploader->uploadImage($request->file('avatar'), 'uploads/admins', 400);
        }

        $admin->fill($validated);
        $admin->save();

        AdminAuditLog::record(
            'profile_updated',
            $admin->id,
            Admin::class,
            $admin->id,
            $oldValues,
            $admin->only(['name', 'username', 'email', 'phone'])
        );

        return back()->with('success', 'Profile successfully update ho gaya.');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();

        $admin->password = $request->validated('password');
        $admin->password_changed_at = now();
        $admin->save();

        // Regenerate session ID after password change for session-fixation protection
        $request->session()->regenerate();

        AdminAuditLog::record('password_changed', $admin->id, Admin::class, $admin->id);

        return back()->with('success', 'Password securely update ho gaya.');
    }

    public function clearCache(): RedirectResponse
    {
        Artisan::call('optimize:clear');
        AdminAuditLog::record('cache_cleared', Auth::guard('admin')->id());

        return back()->with('success', 'Application, route, config & view cache clear ho gaya.');
    }
}
