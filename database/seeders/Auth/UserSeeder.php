<?php

namespace Database\Seeders\Auth;

use App\Auth\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['Super Admin', 'superadmin@tiarabunda.ac.id', UserRole::SUPERADMIN, 'SEED_SUPERADMIN_PASSWORD'],
            ['Admin Umum', 'umum@tiarabunda.ac.id', UserRole::ADMIN_UMUM, 'SEED_ADMIN_UMUM_PASSWORD'],
            ['Admin Berita', 'berita@tiarabunda.ac.id', UserRole::ADMIN_BERITA, 'SEED_ADMIN_BERITA_PASSWORD'],
            ['Admin LPM', 'lpm@tiarabunda.ac.id', UserRole::ADMIN_LPM, 'SEED_ADMIN_LPM_PASSWORD'],
            ['Admin LPPM', 'lppm@tiarabunda.ac.id', UserRole::ADMIN_LPPM, 'SEED_ADMIN_LPPM_PASSWORD'],
        ];

        foreach ($accounts as [$name, $email, $role, $envKey]) {
            if (User::query()->where('email', $email)->exists()) {
                $this->command?->info("Lewati {$email} (sudah ada).");
                continue;
            }

            $password = env($envKey) ?: Str::password(20);

            User::query()->create([
                'name'              => $name,
                'email'             => $email,
                'password'          => Hash::make($password),
                'role'              => $role->value,
                'is_active'         => true,
                'email_verified_at' => now(),
            ]);

            if (! env($envKey)) {
                $this->command?->warn("Password {$email}: {$password}  <- catat sekarang, tidak ditampilkan lagi.");
            }
        }
    }
}
