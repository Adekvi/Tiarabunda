<?php

namespace App\Http\Controllers\Auth\Login;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    private const MAX_ATTEMPTS_IP    = 5;
    private const MAX_ATTEMPTS_EMAIL = 15;
    private const LOCKOUT_SECONDS    = 900; // 15 menit
    private const DECAY_SECONDS      = 60;

    public function index()
    {
        return view('template.auth.sign-in');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'string', 'email:rfc', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:72'],
            'remember' => ['sometimes', 'boolean'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min'      => 'Kata sandi minimal 8 karakter.',
        ]);

        $email      = Str::lower(trim($credentials['email']));
        $ipKey      = $this->throttleKey($email, (string) $request->ip());
        $accountKey = 'login_acc:' . sha1($email);

        if ($this->isLockedOut($ipKey) || $this->isLockedOut($accountKey)) {
            $seconds = max($this->lockoutRemaining($ipKey), $this->lockoutRemaining($accountKey));

            Log::warning('Login blocked: lockout active', [
                'email_hash' => sha1($email),
                'ip'         => $request->ip(),
                'seconds'    => $seconds,
            ]);

            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan gagal. Silakan coba lagi dalam {$seconds} detik.",
            ])->status(429);
        }

        if (
            RateLimiter::tooManyAttempts($ipKey, self::MAX_ATTEMPTS_IP) ||
            RateLimiter::tooManyAttempts($accountKey, self::MAX_ATTEMPTS_EMAIL)
        ) {
            $this->engageLockout($ipKey);
            $this->engageLockout($accountKey);

            throw ValidationException::withMessages([
                'email' => 'Terlalu banyak percobaan masuk. Akses dikunci sementara selama 15 menit.',
            ])->status(429);
        }

        $user = User::where('email', $email)->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            RateLimiter::hit($ipKey, self::DECAY_SECONDS);
            RateLimiter::hit($accountKey, self::LOCKOUT_SECONDS);

            Log::notice('Login failed: invalid credentials', [
                'email_hash' => sha1($email),
                'ip'         => $request->ip(),
                'ua'         => Str::limit((string) $request->userAgent(), 180),
            ]);

            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ]);
        }

        if (! $user->canAccessPanel()) {
            Log::warning('Login denied: inactive or unauthorized role', [
                'user_id'   => $user->id,
                'role'      => $user->role?->value,
                'is_active' => $user->is_active,
                'ip'        => $request->ip(),
            ]);

            throw ValidationException::withMessages([
                'email' => $user->is_active
                    ? 'Akun Anda tidak memiliki izin akses ke portal administrasi.'
                    : 'Akun Anda telah dinonaktifkan. Hubungi Super Administrator.',
            ]);
        }

        RateLimiter::clear($ipKey);
        RateLimiter::clear($accountKey);
        Cache::forget($this->lockoutCacheKey($ipKey));
        Cache::forget($this->lockoutCacheKey($accountKey));

        $remember = $request->boolean('remember');
        Auth::login($user, $remember);
        $request->session()->regenerate();

        // Simpan fingerprint perangkat pada sesi baru
        $request->session()->put('_auth_fingerprint', $this->makeFingerprint($request));

        $user->forceFill([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->saveQuietly();

        Log::info('Login success', [
            'user_id'  => $user->id,
            'role'     => $user->role->value,
            'ip'       => $request->ip(),
            'remember' => $remember,
        ]);

        return $this->safeRedirect($request, $user);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $sessionId = $request->session()->getId();

        Auth::logout();

        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))
                ->where('id', $sessionId)
                ->delete();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $response = redirect()->route('login');

        if ($request->isSecure()) {
            $response->headers->set('Clear-Site-Data', '"cache", "cookies", "storage"');
        }

        return $response;
    }

    private function safeRedirect(Request $request, User $user): RedirectResponse
    {
        $defaultRoute = route($user->role->dashboardRoute());
        $intended     = $request->session()->pull('url.intended');

        if (! $intended) {
            return redirect()->to($defaultRoute);
        }

        $path = parse_url($intended, PHP_URL_PATH) ?: '';

        if (! $user->isSuperAdmin() && str_starts_with($path, '/superadmin')) {
            return redirect()->to($defaultRoute);
        }

        return redirect()->to($intended);
    }

    private function makeFingerprint(Request $request): string
    {
        return hash('sha256', (string) $request->userAgent());
    }

    private function throttleKey(string $email, string $ip): string
    {
        return Str::transliterate(Str::lower($email)) . '|' . $ip;
    }

    private function lockoutCacheKey(string $key): string
    {
        return 'login_lockout:' . sha1($key);
    }

    private function isLockedOut(string $key): bool
    {
        return Cache::has($this->lockoutCacheKey($key));
    }

    private function lockoutRemaining(string $key): int
    {
        $expiresAt = Cache::get($this->lockoutCacheKey($key));
        return is_numeric($expiresAt) ? max(0, (int) $expiresAt - time()) : self::LOCKOUT_SECONDS;
    }

    private function engageLockout(string $key): void
    {
        Cache::put(
            $this->lockoutCacheKey($key),
            now()->addSeconds(self::LOCKOUT_SECONDS)->getTimestamp(),
            self::LOCKOUT_SECONDS
        );
    }
}
