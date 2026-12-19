<?php

use App\Auth\UserRole;
use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\Superadmin\Account\AccountController;
use App\Http\Controllers\Superadmin\Kalender\AcademicCalendarController;
use App\Http\Controllers\Superadmin\Konten\Informasi\BeritaController;
use App\Http\Controllers\Superadmin\Konten\Informasi\FaqController;
use App\Http\Controllers\Superadmin\Konten\Informasi\KegiatanController;
use App\Http\Controllers\Superadmin\Konten\Landing\HeroController;
use App\Http\Controllers\Superadmin\Konten\Landing\LokasiController;
use App\Http\Controllers\Superadmin\Konten\Landing\MenuController;
use App\Http\Controllers\Superadmin\Konten\Landing\SubmenuController;
use App\Http\Controllers\Superadmin\Konten\Landing\TestiController;
use App\Http\Controllers\Superadmin\Konten\Layanan\AkademikController;
use App\Http\Controllers\Superadmin\Konten\Layanan\FasilitasController;
use App\Http\Controllers\Superadmin\Konten\Layanan\KarirController;
use App\Http\Controllers\Superadmin\Konten\Layanan\KemahaController;
use App\Http\Controllers\Superadmin\Konten\Layanan\KerjasamaController;
use App\Http\Controllers\Superadmin\Konten\Layanan\PerpusController;
use App\Http\Controllers\Superadmin\Konten\Lembaga\LPM\LpmController;
use App\Http\Controllers\Superadmin\Konten\Lembaga\LPPM\LppmController;
use App\Http\Controllers\Superadmin\Konten\Pendidikan\AkreditasiController;
use App\Http\Controllers\Superadmin\Konten\Pendidikan\BeasiswaController;
use App\Http\Controllers\Superadmin\Konten\Pendidikan\PmbController;
use App\Http\Controllers\Superadmin\Konten\Pendidikan\Program\FakultasController;
use App\Http\Controllers\Superadmin\Konten\Pendidikan\Program\ProdiController;
use App\Http\Controllers\Superadmin\Konten\Profil\PimpinanController;
use App\Http\Controllers\Superadmin\Konten\Profil\SejarahController;
use App\Http\Controllers\Superadmin\Konten\Profil\StrukturController;
use App\Http\Controllers\Superadmin\Konten\Profil\VisimisiController;
use App\Http\Controllers\Superadmin\Pengaturan\SettingController;
use App\Http\Controllers\Superadmin\Popup\PopupController;
use App\Http\Controllers\Superadmin\Report\ReportController;
use App\Http\Middleware\Security\SanitizeAdminInput;
use Illuminate\Support\Facades\Route;

$registerCrud = static function (string $prefix, string $name, string $controller, string $param, array $opts = []): void {
    $trashDir   = $opts['trash_dir'] ?? 'sampah';
    $restoreVer = $opts['restore_verb'] ?? 'patch';

    Route::prefix($prefix)->name($name . '.')->group(function () use (
        $controller,
        $param,
        $trashDir,
        $restoreVer
    ) {
        Route::get('/', [$controller, 'index'])->name('index');
        Route::get('/create', [$controller, 'create'])->name('create');
        Route::post('/', [$controller, 'store'])->name('store');

        Route::get("/{$trashDir}", [$controller, 'trashed'])->name('trashed');
        Route::delete("/{$trashDir}/kosongkan", [$controller, 'emptyTrash'])->name('empty-trash');

        if ($restoreVer === 'post') {
            Route::post("/{$trashDir}/{id}/restore", [$controller, 'restore'])->name('restore');
        } else {
            Route::patch("/{$trashDir}/{id}/restore", [$controller, 'restore'])->name('restore');
        }

        Route::delete("/{$trashDir}/{id}/force", [$controller, 'forceDelete'])->name('force-delete');

        Route::get("/{{$param}}/edit", [$controller, 'edit'])->name('edit');
        Route::put("/{{$param}}", [$controller, 'update'])->name('update');
        Route::delete("/{{$param}}", [$controller, 'destroy'])->name('destroy');
        Route::patch("/{{$param}}/toggle", [$controller, 'toggle'])->name('toggle');
    });
};

$roleGate = static fn(string ...$roles): string => 'panel.auth:role,' . implode('|', $roles);

Route::middleware(['auth', 'panel.auth', SanitizeAdminInput::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () use ($registerCrud, $roleGate) {
        Route::get('/', DashboardAdminController::class)->name('dashboard');

        // Akun sendiri (semua admin panel)
        Route::prefix('account')->name('account.')->group(function () {
            Route::get('/', [AccountController::class, 'index'])->name('index');
            Route::patch('/profile', [AccountController::class, 'updateProfile'])->name('profile');
            Route::patch('/password', [AccountController::class, 'updatePassword'])->name('password');
        });

        // Report (semua admin panel sesuai matriks)
        Route::prefix('report')->name('report.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::get('/export', [ReportController::class, 'export'])->middleware('throttle:10,1')->name('export');
        });

        // Setting panel 
        Route::get('/setting', [SettingController::class, 'index'])->name('settings.index');

        // =========================================================
        // ADMIN UMUM
        // =========================================================
        Route::middleware($roleGate(UserRole::ADMIN_UMUM->value))->group(function () use ($registerCrud) {
            // Menu & Submenu
            Route::prefix('menu')->name('menu.')->group(function () {
                Route::get('/', [MenuController::class, 'index'])->name('index');
                Route::get('/create', [MenuController::class, 'create'])->name('create');
                Route::post('/', [MenuController::class, 'store'])->name('store');
                Route::get('/trash', [MenuController::class, 'trashed'])->name('trashed');
                Route::delete('/trash/empty', [MenuController::class, 'emptyTrash'])->name('empty-trash');
                Route::patch('/trash/{id}/restore', [MenuController::class, 'restore'])->name('restore');
                Route::delete('/trash/{id}/force', [MenuController::class, 'forceDelete'])->name('force-delete');
                Route::get('/{menu}/edit', [MenuController::class, 'edit'])->name('edit');
                Route::put('/{menu}', [MenuController::class, 'update'])->name('update');
                Route::delete('/{menu}', [MenuController::class, 'destroy'])->name('destroy');
                Route::patch('/{menu}/toggle', [MenuController::class, 'toggle'])->name('toggle');

                Route::prefix('{menu}/submenu')->name('submenu.')->group(function () {
                    Route::get('/', [SubmenuController::class, 'index'])->name('index');
                    Route::get('/create', [SubmenuController::class, 'create'])->name('create');
                    Route::post('/', [SubmenuController::class, 'store'])->name('store');
                    Route::get('/trash', [SubmenuController::class, 'trashed'])->name('trashed');
                    Route::delete('/trash/empty', [SubmenuController::class, 'emptyTrash'])->name('empty-trash');
                    Route::patch('/trash/{id}/restore', [SubmenuController::class, 'restore'])->name('restore');
                    Route::delete('/trash/{id}/force', [SubmenuController::class, 'forceDelete'])->name('force-delete');
                    Route::get('/{submenu}/edit', [SubmenuController::class, 'edit'])->name('edit');
                    Route::put('/{submenu}', [SubmenuController::class, 'update'])->name('update');
                    Route::delete('/{submenu}', [SubmenuController::class, 'destroy'])->name('destroy');
                    Route::patch('/{submenu}/toggle', [SubmenuController::class, 'toggle'])->name('toggle');
                });
            });

            // Hero
            Route::prefix('hero')->name('hero.')->group(function () {
                Route::get('/', [HeroController::class, 'index'])->name('index');
                Route::get('/edit', [HeroController::class, 'edit'])->name('edit');
                Route::put('/', [HeroController::class, 'update'])->name('update');
            });

            // Popup
            Route::prefix('popup')->name('popup.')->group(function () {
                Route::get('/', [PopupController::class, 'index'])->name('index');
                Route::get('/create', [PopupController::class, 'create'])->name('create');
                Route::post('/', [PopupController::class, 'store'])->name('store');
                Route::get('/{popup}/edit', [PopupController::class, 'edit'])->name('edit');
                Route::put('/{popup}', [PopupController::class, 'update'])->name('update');
                Route::patch('/{popup}/toggle', [PopupController::class, 'toggleStatus'])->name('toggle');
                Route::delete('/{popup}', [PopupController::class, 'destroy'])->name('destroy');
                Route::post('/{id}/restore', [PopupController::class, 'restore'])->name('restore');
                Route::delete('/{id}/force', [PopupController::class, 'forceDestroy'])->name('force-destroy');
            });

            // Lokasi & Testimoni
            $registerCrud('lokasi', 'lokasi', LokasiController::class, 'lokasi', ['trash_dir' => 'trash']);
            Route::resource('testimoni', TestiController::class)->except(['show']);
            Route::patch('testimoni/{testimoni}/toggle', [TestiController::class, 'toggle'])->name('testimoni.toggle');
            Route::patch('testimoni/{id}/restore', [TestiController::class, 'restore'])->name('testimoni.restore');
            Route::delete('testimoni/{id}/force-delete', [TestiController::class, 'forceDelete'])->name('testimoni.force-delete');

            // Profil (kecuali akreditasi yang juga dipakai admin_lpm)
            $registerCrud('sejarah', 'sejarah', SejarahController::class, 'sejarah');
            $registerCrud('visimisi', 'visimisi', VisimisiController::class, 'visimisi');
            $registerCrud('pimpinan', 'pimpinan', PimpinanController::class, 'pimpinan');
            $registerCrud('struktur', 'struktur', StrukturController::class, 'struktur');

            // Pendidikan (kecuali akreditasi yang juga dipakai admin_lpm)
            $registerCrud('fakultas', 'fakultas', FakultasController::class, 'fakultas', ['restore_verb' => 'post']);
            $registerCrud('prodi', 'prodi', ProdiController::class, 'prodi', ['restore_verb' => 'post']);
            $registerCrud('pmb', 'pmb', PmbController::class, 'pmb', ['trash_dir' => 'trash']);
            $registerCrud('beasiswa', 'beasiswa', BeasiswaController::class, 'beasiswa', ['trash_dir' => 'trash']);

            // Layanan
            $registerCrud('perpus', 'perpus', PerpusController::class, 'perpus', ['trash_dir' => 'trash']);
            $registerCrud('kemaha', 'kemaha', KemahaController::class, 'kemaha', ['trash_dir' => 'trash']);
            $registerCrud('karir', 'karir', KarirController::class, 'karir', ['trash_dir' => 'trash']);
            $registerCrud('akademik', 'akademik', AkademikController::class, 'akademik', ['trash_dir' => 'trash']);
            $registerCrud('fasilitas', 'fasilitas', FasilitasController::class, 'fasilita', ['trash_dir' => 'trashed']);
            $registerCrud('kerjasama', 'kerjasama', KerjasamaController::class, 'kerjasama', ['trash_dir' => 'trash']);

            // Kegiatan
            Route::resource('kegiatan', KegiatanController::class)->except(['show']);
            Route::patch('kegiatan/{kegiatan}/toggle', [KegiatanController::class, 'toggle'])->name('kegiatan.toggle');
            Route::post('kegiatan/{id}/restore', [KegiatanController::class, 'restore'])->whereNumber('id')->name('kegiatan.restore');
            Route::delete('kegiatan/{id}/force-delete', [KegiatanController::class, 'forceDelete'])->whereNumber('id')->name('kegiatan.force-delete');

            // Kalender Akademik
            Route::get('/calendar', [AcademicCalendarController::class, 'index'])->name('calendar');
            Route::prefix('calendar')->name('calendar.')->group(function () {
                Route::post('/', [AcademicCalendarController::class, 'store'])->name('store');
                Route::get('/template', [AcademicCalendarController::class, 'downloadTemplate'])->name('template');
                Route::post('/import', [AcademicCalendarController::class, 'import'])->name('import');
                Route::put('/{event}', [AcademicCalendarController::class, 'update'])->name('update');
                Route::delete('/{event}', [AcademicCalendarController::class, 'destroy'])->name('destroy');
            });
        });

        // =========================================================
        // ADMIN BERITA (berita & faq)
        // =========================================================
        Route::middleware($roleGate(UserRole::ADMIN_UMUM->value, UserRole::ADMIN_BERITA->value))->group(function () {
            Route::resource('berita', BeritaController::class)->except(['show']);
            Route::patch('berita/{berita}/toggle', [BeritaController::class, 'toggle'])->name('berita.toggle');
            Route::post('berita/{id}/restore', [BeritaController::class, 'restore'])->name('berita.restore');
            Route::delete('berita/{id}/force', [BeritaController::class, 'forceDestroy'])->name('berita.force-destroy');

            Route::get('faq/trash', [FaqController::class, 'trash'])->name('faq.trash');
            Route::patch('faq/{id}/restore', [FaqController::class, 'restore'])->name('faq.restore');
            Route::delete('faq/{id}/force-delete', [FaqController::class, 'forceDelete'])->name('faq.force-delete');
            Route::resource('faq', FaqController::class)->except(['show']);
            Route::patch('faq/{faq}/toggle', [FaqController::class, 'toggle'])->name('faq.toggle');
        });

        // =========================================================
        // ADMIN LPM (akreditasi & lpm)
        // =========================================================
        Route::middleware($roleGate(UserRole::ADMIN_UMUM->value, UserRole::ADMIN_LPM->value))->group(function () use ($registerCrud) {
            $registerCrud('akreditasi', 'akreditasi', AkreditasiController::class, 'akreditasi', ['trash_dir' => 'trash']);
            $registerCrud('lpm', 'lpm', LpmController::class, 'lpm', ['trash_dir' => 'trash']);
        });

        // =========================================================
        // ADMIN LPPM (lppm)
        // =========================================================
        Route::middleware($roleGate(UserRole::ADMIN_UMUM->value, UserRole::ADMIN_LPPM->value))->group(function () use ($registerCrud) {
            $registerCrud('lppm', 'lppm', LppmController::class, 'lppm', ['trash_dir' => 'trash']);
        });
    });
