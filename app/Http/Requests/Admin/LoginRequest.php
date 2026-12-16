<?php

namespace App\Http\Requests\Admin;

use App\Models\Admin;
use App\Models\AdminAuditLog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'login' => ['required', 'string', 'max:191'],
            'password' => ['required', 'string', 'min:6', 'max:128'],
            'remember' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'login.required' => 'Email ya username enter karein.',
            'password.required' => 'Password enter karein.',
        ];
    }

    public function authenticate(): Admin
    {
        $this->ensureIsNotRateLimited();

        $loginInput = trim((string) $this->input('login'));
        $field = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        /** @var Admin|null $admin */
        $admin = Admin::where($field, $loginInput)->first();

        if (! $admin) {
            RateLimiter::hit($this->throttleKey(), $this->lockoutSeconds());
            AdminAuditLog::record('login_failed', null, null, null, null, [
                'login' => $loginInput,
                'reason' => 'user_not_found',
            ]);

            throw ValidationException::withMessages([
                'login' => 'Invalid login credentials.',
            ]);
        }

        if (! $admin->isActive()) {
            AdminAuditLog::record('login_blocked', $admin->id, Admin::class, $admin->id, null, [
                'reason' => 'status_' . $admin->status,
            ]);

            throw ValidationException::withMessages([
                'login' => 'Yeh admin account inactive ya suspended hai. Super Admin se contact karein.',
            ]);
        }

        if ($admin->isLocked()) {
            $minutes = $admin->lockoutMinutesRemaining();
            AdminAuditLog::record('login_blocked', $admin->id, Admin::class, $admin->id, null, [
                'reason' => 'account_locked',
                'minutes_remaining' => $minutes,
            ]);

            throw ValidationException::withMessages([
                'login' => "Too many failed attempts. Account {$minutes} minute(s) ke liye lock hai.",
            ]);
        }

        if (! Hash::check((string) $this->input('password'), $admin->password)) {
            $admin->recordFailedLogin();
            RateLimiter::hit($this->throttleKey(), $this->lockoutSeconds());

            AdminAuditLog::record('login_failed', $admin->id, Admin::class, $admin->id, null, [
                'reason' => 'wrong_password',
                'failed_attempts' => $admin->failed_attempts,
            ]);

            $remaining = max(0, (int) config('cms.security.max_login_attempts', 5) - (int) $admin->failed_attempts);
            $msg = $remaining > 0
                ? "Invalid login credentials. ({$remaining} attempt(s) remaining)"
                : 'Account temporarily locked due to multiple failed login attempts.';

            throw ValidationException::withMessages([
                'login' => $msg,
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        $admin->recordSuccessfulLogin((string) $this->ip());

        Auth::guard('admin')->login($admin, $this->boolean('remember'));
        $this->session()->regenerate();

        AdminAuditLog::record('login_success', $admin->id, Admin::class, $admin->id);

        return $admin;
    }

    protected function ensureIsNotRateLimited(): void
    {
        $maxAttempts = (int) config('cms.security.max_login_attempts', 5);

        if (! RateLimiter::tooManyAttempts($this->throttleKey(), $maxAttempts)) {
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttleKey());
        $minutes = (int) ceil($seconds / 60);

        AdminAuditLog::record('login_rate_limited', null, null, null, null, [
            'login' => trim((string) $this->input('login')),
            'retry_after_seconds' => $seconds,
        ]);

        throw ValidationException::withMessages([
            'login' => "Too many login attempts from your IP. Please try again in {$minutes} minute(s).",
        ]);
    }

    protected function throttleKey(): string
    {
        return 'admin_login:' . Str::transliterate(Str::lower(trim((string) $this->input('login')))) . '|' . $this->ip();
    }

    protected function lockoutSeconds(): int
    {
        return (int) config('cms.security.lockout_minutes', 15) * 60;
    }
}