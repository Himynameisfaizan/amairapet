<?php

namespace App\Http\Middleware;

use App\Models\AdminAuditLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminIsActive
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
         $admin = Auth::guard('admin')->user();

        if (! $admin || ! $admin->isActive() || $admin->isLocked()) {
            $adminId = $admin?->id;

            AdminAuditLog::record('forced_logout', $adminId, null, null, null, [
                'reason' => ! $admin ? 'missing' : ($admin->isLocked() ? 'account_locked' : 'status_' . $admin->status),
            ]);

            Auth::guard('admin')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('admin.login')
                ->with('error', 'Your admin account is inactive or temporarily locked.');
        }
        
        return $next($request);
    }
}
