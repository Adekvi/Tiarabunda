<?php

namespace Database\Seeders;

// use App\Models\User;

use Database\Seeders\Akses\DashboardMenuAccessSeeder;
use Database\Seeders\Akses\DashboardMenuSeeder;
use Database\Seeders\Akses\LandingMenuSeeder;
use Database\Seeders\Auth\UserSeeder;
use Database\Seeders\Kalender\AcademicEventSeeder;
use Database\Seeders\Landing\HeroSeeder;
use Database\Seeders\Landing\Informasi\BeritaSeeder;
use Database\Seeders\Landing\Informasi\FaqSeeder;
use Database\Seeders\Landing\Layanan\AkademikSeeder;
use Database\Seeders\Landing\Layanan\FasilitasSeeder;
use Database\Seeders\Landing\Layanan\KemahaSeeder;
use Database\Seeders\Landing\Layanan\PerpusSeeder;
use Database\Seeders\Landing\Lembaga\LppmSeeder;
use Database\Seeders\Landing\LokasiSeeder;
use Database\Seeders\Landing\Pendidikan\AkreditasiSeeder;
use Database\Seeders\Landing\Pendidikan\BeasiswaSeeder;
use Database\Seeders\Landing\Pendidikan\FakultasSeeder;
use Database\Seeders\Landing\Pendidikan\PmbSeeder;
use Database\Seeders\Landing\Pendidikan\ProdiSeeder;
use Database\Seeders\Landing\PopupSeeder;
use Database\Seeders\Landing\Profil\PimpinanSeeder;
use Database\Seeders\Landing\Profil\SejarahSeeder;
use Database\Seeders\Landing\Profil\StrukturSeeder;
use Database\Seeders\Landing\Profil\VisiSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            DashboardMenuSeeder::class,
            LandingMenuSeeder::class,
            DashboardMenuAccessSeeder::class,
            HeroSeeder::class,
            LokasiSeeder::class,

            // Landing Profil
            SejarahSeeder::class,
            VisiSeeder::class,
            PimpinanSeeder::class,
            StrukturSeeder::class,

            // Landing Pendidikan
            FakultasSeeder::class,
            AkreditasiSeeder::class,
            ProdiSeeder::class,
            PmbSeeder::class,
            BeasiswaSeeder::class,

            // Landing Layanan
            FasilitasSeeder::class,
            PerpusSeeder::class,
            KemahaSeeder::class,
            AkademikSeeder::class,

            // Landing lembaga
            LppmSeeder::class,

            // Landing Informasi
            BeritaSeeder::class,
            FaqSeeder::class,
            PopupSeeder::class,

            // Kalender
            AcademicEventSeeder::class,
        ]);

        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
