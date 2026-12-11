<?php

namespace App\Http\Controllers\Auth\Forgot;

use App\Http\Controllers\Controller;
use App\Services\Auth\PasswordResetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ForgotController extends Controller
{
    private const MAX_ATTEMPTS_IP    = 5;
    private const MAX_ATTEMPTS_EMAIL = 3;
    private const DECAY_SECONDS      = 300;

    public function showLinkRequestForm(): View
    {
        return view('template.auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request, PasswordResetService $service): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
        ]);

        $email    = Str::lower(trim($validated['email']));
        $ipKey    = 'pwd_forgot_ip:' . sha1((string) $request->ip());
        $emailKey = 'pwd_forgot_em:' . sha1($email);

        if (
            RateLimiter::tooManyAttempts($ipKey, self::MAX_ATTEMPTS_IP) ||
            RateLimiter::tooManyAttempts($emailKey, self::MAX_ATTEMPTS_EMAIL)
        ) {
            $seconds = max(RateLimiter::availableIn($ipKey), RateLimiter::availableIn($emailKey));

            throw ValidationException::withMessages([
                'email' => "Terlalu banyak permintaan. Silakan coba lagi dalam {$seconds} detik.",
            ])->status(429);
        }

        RateLimiter::hit($ipKey, self::DECAY_SECONDS);
        RateLimiter::hit($emailKey, self::DECAY_SECONDS);

        $service->sendResetLink($email, (string) $request->ip());

        return back()->with(
            'status',
            'Jika alamat email tersebut terdaftar dan aktif, kami telah mengirimkan tautan untuk mengatur ulang kata sandi.'
        );
    }

    public function showResetForm(Request $request, string $token, PasswordResetService $service): View
    {
        $email = Str::lower(trim((string) $request->query('email', '')));
        $tokenValid = $service->isTokenValid($email, $token);

        return view('template.auth.reset-password', [
            'token'      => $token,
            'email'      => $email,
            'tokenValid' => $tokenValid,
        ]);
    }

    public function reset(Request $request, PasswordResetService $service): RedirectResponse
    {
        $validated = $request->validate([
            'token'    => ['required', 'string', 'size:64'],
            'email'    => ['required', 'string', 'email:rfc', 'max:255'],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)->letters()->numbers(),
                'max:72',
            ],
        ], [
            'email.required'      => 'Email wajib diisi.',
            'email.email'         => 'Format email tidak valid.',
            'password.required'   => 'Kata sandi baru wajib diisi.',
            'password.confirmed'  => 'Konfirmasi kata sandi tidak cocok.',
            'password.min'        => 'Kata sandi baru minimal 8 karakter.',
        ]);

        $ipKey = 'pwd_reset_ip:' . sha1((string) $request->ip());
        if (RateLimiter::tooManyAttempts($ipKey, self::MAX_ATTEMPTS_IP)) {
            $seconds = RateLimiter::availableIn($ipKey);
            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik.",
            ])->status(429);
        }

        RateLimiter::hit($ipKey, self::DECAY_SECONDS);

        $ok = $service->resetPassword(
            $validated['email'],
            $validated['token'],
            $validated['password'],
            (string) $request->ip()
        );

        if (! $ok) {
            throw ValidationException::withMessages([
                'email' => 'Tautan atur ulang kata sandi tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.',
            ]);
        }

        RateLimiter::clear($ipKey);

        return redirect()
            ->route('login')
            ->with('status', 'Kata sandi berhasil diperbarui. Silakan masuk dengan kata sandi baru Anda.');
    }
}
