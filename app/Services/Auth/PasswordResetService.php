<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Notifications\Auth\ResetPasswordNotification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PasswordResetService
{
    private const TABLE = 'password_reset_tokens';

    public function sendResetLink(string $rawEmail, string $ip): void
    {
        $email = Str::lower(trim($rawEmail));
        $expireMinutes = (int) config('auth.passwords.users.expire', 60);
        $throttleSeconds = (int) config('auth.passwords.users.throttle', 60);

        $user = User::query()
            ->select(['id', 'name', 'email', 'role', 'is_active'])
            ->where('email', $email)
            ->first();

        if (! $user || ! $user->canAccessPanel()) {
            Log::notice('Password reset requested for unknown or inactive account', [
                'email_hash' => sha1($email),
                'ip'         => $ip,
            ]);
            return;
        }

        $existing = DB::table(self::TABLE)
            ->where('email', $email)
            ->first();

        if ($existing && $existing->created_at) {
            $createdAt = Carbon::parse($existing->created_at);
            if ($createdAt->addSeconds($throttleSeconds)->isFuture()) {
                return;
            }
        }

        $plainToken = Str::random(64);

        DB::table(self::TABLE)->updateOrInsert(
            ['email' => $email],
            [
                'token'      => Hash::make($plainToken),
                'created_at' => now(),
            ]
        );

        $user->notify(new ResetPasswordNotification($plainToken, $email, $expireMinutes));

        Log::info('Password reset link dispatched', [
            'user_id' => $user->id,
            'ip'      => $ip,
        ]);
    }

    public function isTokenValid(string $rawEmail, string $plainToken): bool
    {
        $email = Str::lower(trim($rawEmail));
        if ($email === '' || $plainToken === '') {
            return false;
        }

        $record = DB::table(self::TABLE)
            ->where('email', $email)
            ->first();

        if (! $record || ! $record->created_at) {
            return false;
        }

        $expireMinutes = (int) config('auth.passwords.users.expire', 60);
        if (Carbon::parse($record->created_at)->addMinutes($expireMinutes)->isPast()) {
            DB::table(self::TABLE)->where('email', $email)->delete();
            return false;
        }

        return Hash::check($plainToken, $record->token);
    }

    public function resetPassword(string $rawEmail, string $plainToken, string $newPassword, string $ip): bool
    {
        $email = Str::lower(trim($rawEmail));

        if (! $this->isTokenValid($email, $plainToken)) {
            Log::warning('Password reset failed: invalid or expired token', [
                'email_hash' => sha1($email),
                'ip'         => $ip,
            ]);
            return false;
        }

        $user = User::query()->where('email', $email)->first();

        if (! $user || ! $user->canAccessPanel()) {
            DB::table(self::TABLE)->where('email', $email)->delete();
            return false;
        }

        DB::transaction(function () use ($user, $email, $newPassword): void {
            $user->forceFill([
                'password'       => $newPassword,
                'remember_token' => Str::random(60),
            ])->save();

            DB::table(self::TABLE)->where('email', $email)->delete();

            if (config('session.driver') === 'database') {
                DB::table(config('session.table', 'sessions'))
                    ->where('user_id', $user->id)
                    ->delete();
            }
        });

        Log::info('Password reset completed successfully', [
            'user_id' => $user->id,
            'ip'      => $ip,
        ]);

        return true;
    }
}
