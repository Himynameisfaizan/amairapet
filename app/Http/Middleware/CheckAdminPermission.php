<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminPermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        /** @var Admin|null $admin */
        $admin = Auth::guard('admin')->user();

        if (! $admin || ! $admin->canModule($permission)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'You do not have permission for this module.'], 403);
            }

            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'Aapko is module ka access permission nahi hai.');
        }

        return $next($request);
    }
}
