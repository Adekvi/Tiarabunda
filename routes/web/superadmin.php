<?php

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
use App\Http\Controllers\Superadmin\User\UserManagementController;
use App\Http\Middleware\Security\SanitizeAdminInput;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'can:access-superadmin', SanitizeAdminInput::class])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {
        Route::view('/', 'superadmin.index')->name('dashboard');

        // Menu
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

            // Submenu nested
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

        // Hero Section
        Route::prefix('hero')->name('hero.')->group(function () {
            Route::get('/', [HeroController::class, 'index'])->name('index');
            Route::get('/edit', [HeroController::class, 'edit'])->name('edit');
            Route::put('/', [HeroController::class, 'update'])->name('update');
        });

        Route::prefix('lokasi')->name('lokasi.')->group(function () {
            Route::get('/', [LokasiController::class, 'index'])->name('index');
            Route::get('/create', [LokasiController::class, 'create'])->name('create');
            Route::post('/', [LokasiController::class, 'store'])->name('store');

            Route::get('/trash', [LokasiController::class, 'trashed'])->name('trashed');
            Route::delete('/trash/empty', [LokasiController::class, 'emptyTrash'])->name('empty-trash');
            Route::patch('/trash/{id}/restore', [LokasiController::class, 'restore'])->name('restore');
            Route::delete('/trash/{id}/force', [LokasiController::class, 'forceDelete'])->name('force-delete');

            Route::get('/{lokasi}/edit', [LokasiController::class, 'edit'])->name('edit');
            Route::put('/{lokasi}', [LokasiController::class, 'update'])->name('update');
            Route::delete('/{lokasi}', [LokasiController::class, 'destroy'])->name('destroy');
            Route::patch('/{lokasi}/toggle', [LokasiController::class, 'toggle'])->name('toggle');
        });

        Route::prefix('struktur')->name('struktur.')->group(function () {
            Route::get('/',               [StrukturController::class, 'index'])->name('index');
            Route::get('/sampah',         [StrukturController::class, 'trashed'])->name('trashed');
            Route::get('/create',         [StrukturController::class, 'create'])->name('create');
            Route::get('/{struktur}/edit', [StrukturController::class, 'edit'])->name('edit');

            Route::middleware('throttle:30,1')->group(function () {
                Route::post('/',                   [StrukturController::class, 'store'])->name('store');
                Route::put('/{struktur}',          [StrukturController::class, 'update'])->name('update');
                Route::delete('/{struktur}',       [StrukturController::class, 'destroy'])->name('destroy');
                Route::patch('/{struktur}/toggle', [StrukturController::class, 'toggle'])->name('toggle');

                Route::delete('/sampah/kosongkan',   [StrukturController::class, 'emptyTrash'])->name('empty-trash');
                Route::patch('/sampah/{id}/restore', [StrukturController::class, 'restore'])->name('restore');
                Route::delete('/sampah/{id}/force',  [StrukturController::class, 'forceDelete'])->name('force-delete');
            });
        });

        Route::resource('testimoni', TestiController::class)->except(['show']);
        Route::patch('testimoni/{testimoni}/toggle', [TestiController::class, 'toggle'])
            ->name('testimoni.toggle');
        Route::patch('testimoni/{id}/restore', [TestiController::class, 'restore'])
            ->name('testimoni.restore');
        Route::delete('testimoni/{id}/force-delete', [TestiController::class, 'forceDelete'])
            ->name('testimoni.force-delete');

        /*
        | Profil    
        */
        Route::prefix('sejarah')->name('sejarah.')->group(function () {
            Route::get('/', [SejarahController::class, 'index'])->name('index');
            Route::get('/sampah', [SejarahController::class, 'trashed'])->name('trashed');

            Route::get('/create', [SejarahController::class, 'create'])->name('create');
            Route::post('/', [SejarahController::class, 'store'])->name('store');
            Route::get('/{sejarah}/edit', [SejarahController::class, 'edit'])->name('edit');
            Route::put('/{sejarah}', [SejarahController::class, 'update'])->name('update');
            Route::delete('/{sejarah}', [SejarahController::class, 'destroy'])->name('destroy');
            Route::patch('/{sejarah}/toggle', [SejarahController::class, 'toggle'])->name('toggle');

            Route::delete('/sampah/kosongkan', [SejarahController::class, 'emptyTrash'])->name('empty-trash');
            Route::patch('/sampah/{id}/restore', [SejarahController::class, 'restore'])->name('restore');
            Route::delete('/sampah/{id}/force', [SejarahController::class, 'forceDelete'])->name('force-delete');
        });

        Route::prefix('visimisi')->name('visimisi.')->group(function () {
            Route::get('/', [VisimisiController::class, 'index'])->name('index');
            Route::get('/sampah', [VisimisiController::class, 'trashed'])->name('trashed');

            Route::get('/create', [VisimisiController::class, 'create'])->name('create');
            Route::post('/', [VisimisiController::class, 'store'])->name('store');
            Route::get('/{visimisi}/edit', [VisimisiController::class, 'edit'])->name('edit');
            Route::put('/{visimisi}', [VisimisiController::class, 'update'])->name('update');
            Route::delete('/{visimisi}', [VisimisiController::class, 'destroy'])->name('destroy');
            Route::patch('/{visimisi}/toggle', [VisimisiController::class, 'toggle'])->name('toggle');

            Route::delete('/sampah/kosongkan', [VisimisiController::class, 'emptyTrash'])->name('empty-trash');
            Route::patch('/sampah/{id}/restore', [VisimisiController::class, 'restore'])->name('restore');
            Route::delete('/sampah/{id}/force', [VisimisiController::class, 'forceDelete'])->name('force-delete');
        });

        Route::prefix('pimpinan')->name('pimpinan.')->group(function () {
            Route::get('/',               [PimpinanController::class, 'index'])->name('index');
            Route::get('/sampah',         [PimpinanController::class, 'trashed'])->name('trashed');
            Route::get('/create',         [PimpinanController::class, 'create'])->name('create');
            Route::post('/',              [PimpinanController::class, 'store'])->name('store');

            // Statis dulu
            Route::delete('/sampah/kosongkan', [PimpinanController::class, 'emptyTrash'])->name('empty-trash');
            Route::patch('/sampah/{id}/restore', [PimpinanController::class, 'restore'])->name('restore');
            Route::delete('/sampah/{id}/force', [PimpinanController::class, 'forceDelete'])->name('force-delete');

            Route::get('/{pimpinan}/edit', [PimpinanController::class, 'edit'])->name('edit');
            Route::put('/{pimpinan}',     [PimpinanController::class, 'update'])->name('update');
            Route::delete('/{pimpinan}',  [PimpinanController::class, 'destroy'])->name('destroy');
            Route::patch('/{pimpinan}/toggle', [PimpinanController::class, 'toggle'])->name('toggle');
        });

        Route::prefix('struktur')->name('struktur.')->group(function () {
            Route::get('/',               [StrukturController::class, 'index'])->name('index');
            Route::get('/sampah',         [StrukturController::class, 'trashed'])->name('trashed');
            Route::get('/create',         [StrukturController::class, 'create'])->name('create');
            Route::post('/',              [StrukturController::class, 'store'])->name('store');

            // Statis dulu
            Route::delete('/sampah/kosongkan', [StrukturController::class, 'emptyTrash'])->name('empty-trash');
            Route::patch('/sampah/{id}/restore', [StrukturController::class, 'restore'])->name('restore');
            Route::delete('/sampah/{id}/force', [StrukturController::class, 'forceDelete'])->name('force-delete');

            Route::get('/{struktur}/edit', [StrukturController::class, 'edit'])->name('edit');
            Route::put('/{struktur}',     [StrukturController::class, 'update'])->name('update');
            Route::delete('/{struktur}',  [StrukturController::class, 'destroy'])->name('destroy');
            Route::patch('/{struktur}/toggle', [StrukturController::class, 'toggle'])->name('toggle');
        });

        /*
        | Pendidikan
        */
        Route::prefix('fakultas')->name('fakultas.')->group(function () {
            Route::get('/',               [FakultasController::class, 'index'])->name('index');
            Route::get('/sampah',         [FakultasController::class, 'trashed'])->name('trashed');
            Route::get('/create',         [FakultasController::class, 'create'])->name('create');
            Route::post('/',              [FakultasController::class, 'store'])->name('store');

            // Statis dulu
            Route::delete('/sampah/kosongkan', [FakultasController::class, 'emptyTrash'])->name('empty-trash');
            Route::post('/sampah/{id}/restore', [FakultasController::class, 'restore'])->name('restore');
            Route::delete('/sampah/{id}/force', [FakultasController::class, 'forceDelete'])->name('force-delete');

            Route::get('/{fakultas}/edit', [FakultasController::class, 'edit'])->name('edit');
            Route::put('/{fakultas}',     [FakultasController::class, 'update'])->name('update');
            Route::delete('/{fakultas}',  [FakultasController::class, 'destroy'])->name('destroy');
            Route::patch('/{fakultas}/toggle', [FakultasController::class, 'toggle'])->name('toggle');
        });

        Route::prefix('prodi')->name('prodi.')->group(function () {
            Route::get('/', [ProdiController::class, 'index'])->name('index');
            Route::get('/sampah', [ProdiController::class, 'trashed'])->name('trashed');
            Route::get('/create', [ProdiController::class, 'create'])->name('create');
            Route::post('/', [ProdiController::class, 'store'])->name('store');

            Route::delete('/sampah/kosongkan', [ProdiController::class, 'emptyTrash'])->name('empty-trash');
            Route::post('/sampah/{id}/restore', [ProdiController::class, 'restore'])->name('restore');
            Route::delete('/sampah/{id}/force', [ProdiController::class, 'forceDelete'])->name('force-delete');

            Route::get('/{prodi}/edit', [ProdiController::class, 'edit'])->name('edit');
            Route::put('/{prodi}', [ProdiController::class, 'update'])->name('update');
            Route::delete('/{prodi}', [ProdiController::class, 'destroy'])->name('destroy');
            Route::patch('/{prodi}/toggle', [ProdiController::class, 'toggle'])->name('toggle');
        });

        Route::prefix('pmb')->name('pmb.')->group(function () {
            Route::get('/', [PmbController::class, 'index'])->name('index');
            Route::get('/create', [PmbController::class, 'create'])->name('create');
            Route::post('/', [PmbController::class, 'store'])->name('store');

            Route::get('/trash', [PmbController::class, 'trashed'])->name('trashed');
            Route::delete('/trash/empty', [PmbController::class, 'emptyTrash'])->name('empty-trash');
            Route::patch('/trash/{id}/restore', [PmbController::class, 'restore'])->name('restore');
            Route::delete('/trash/{id}/force', [PmbController::class, 'forceDelete'])->name('force-delete');
            // -------------------------------------------------------------

            Route::get('/{pmb}/edit', [PmbController::class, 'edit'])->name('edit');
            Route::put('/{pmb}', [PmbController::class, 'update'])->name('update');
            Route::delete('/{pmb}', [PmbController::class, 'destroy'])->name('destroy');
            Route::patch('/{pmb}/toggle', [PmbController::class, 'toggle'])->name('toggle');
        });

        Route::prefix('beasiswa')->name('beasiswa.')->group(function () {
            Route::get('/', [BeasiswaController::class, 'index'])->name('index');
            Route::get('/create', [BeasiswaController::class, 'create'])->name('create');
            Route::post('/', [BeasiswaController::class, 'store'])->name('store');

            Route::get('/trash', [BeasiswaController::class, 'trashed'])->name('trashed');
            Route::delete('/trash/empty', [BeasiswaController::class, 'emptyTrash'])->name('empty-trash');
            Route::patch('/trash/{id}/restore', [BeasiswaController::class, 'restore'])->name('restore');
            Route::delete('/trash/{id}/force', [BeasiswaController::class, 'forceDelete'])->name('force-delete');
            // -------------------------------------------------------------

            Route::get('/{beasiswa}/edit', [BeasiswaController::class, 'edit'])->name('edit');
            Route::put('/{beasiswa}', [BeasiswaController::class, 'update'])->name('update');
            Route::delete('/{beasiswa}', [BeasiswaController::class, 'destroy'])->name('destroy');
            Route::patch('/{beasiswa}/toggle', [BeasiswaController::class, 'toggle'])->name('toggle');
        });

        Route::prefix('akreditasi')->name('akreditasi.')->group(function () {
            Route::get('/', [AkreditasiController::class, 'index'])->name('index');
            Route::get('/create', [AkreditasiController::class, 'create'])->name('create');
            Route::post('/', [AkreditasiController::class, 'store'])->name('store');

            Route::get('/trash', [AkreditasiController::class, 'trashed'])->name('trashed');
            Route::delete('/trash/empty', [AkreditasiController::class, 'emptyTrash'])->name('empty-trash');
            Route::patch('/trash/{id}/restore', [AkreditasiController::class, 'restore'])->name('restore');
            Route::delete('/trash/{id}/force', [AkreditasiController::class, 'forceDelete'])->name('force-delete');
            // -------------------------------------------------------------

            Route::get('/{akreditasi}/edit', [AkreditasiController::class, 'edit'])->name('edit');
            Route::put('/{akreditasi}', [AkreditasiController::class, 'update'])->name('update');
            Route::delete('/{akreditasi}', [AkreditasiController::class, 'destroy'])->name('destroy');
            Route::patch('/{akreditasi}/toggle', [AkreditasiController::class, 'toggle'])->name('toggle');
        });

        /*
        | Layanan
        */

        Route::prefix('perpus')->name('perpus.')->group(function () {
            Route::get('/', [PerpusController::class, 'index'])->name('index');
            Route::get('/create', [PerpusController::class, 'create'])->name('create');
            Route::post('/', [PerpusController::class, 'store'])->name('store');

            Route::get('/trash', [PerpusController::class, 'trashed'])->name('trashed');
            Route::delete('/trash/empty', [PerpusController::class, 'emptyTrash'])->name('empty-trash');
            Route::patch('/trash/{id}/restore', [PerpusController::class, 'restore'])->name('restore');
            Route::delete('/trash/{id}/force', [PerpusController::class, 'forceDelete'])->name('force-delete');
            // -------------------------------------------------------------

            Route::get('/{perpus}/edit', [PerpusController::class, 'edit'])->name('edit');
            Route::put('/{perpus}', [PerpusController::class, 'update'])->name('update');
            Route::delete('/{perpus}', [PerpusController::class, 'destroy'])->name('destroy');
            Route::patch('/{perpus}/toggle', [PerpusController::class, 'toggle'])->name('toggle');
        });

        Route::prefix('kemaha')->name('kemaha.')->group(function () {
            Route::get('/', [KemahaController::class, 'index'])->name('index');
            Route::get('/create', [KemahaController::class, 'create'])->name('create');
            Route::post('/', [KemahaController::class, 'store'])->name('store');

            Route::get('/trash', [KemahaController::class, 'trashed'])->name('trashed');
            Route::delete('/trash/empty', [KemahaController::class, 'emptyTrash'])->name('empty-trash');
            Route::patch('/trash/{id}/restore', [KemahaController::class, 'restore'])->name('restore');
            Route::delete('/trash/{id}/force', [KemahaController::class, 'forceDelete'])->name('force-delete');
            // -------------------------------------------------------------

            Route::get('/{kemaha}/edit', [KemahaController::class, 'edit'])->name('edit');
            Route::put('/{kemaha}', [KemahaController::class, 'update'])->name('update');
            Route::delete('/{kemaha}', [KemahaController::class, 'destroy'])->name('destroy');
            Route::patch('/{kemaha}/toggle', [KemahaController::class, 'toggle'])->name('toggle');
        });

        Route::prefix('karir')->name('karir.')->group(function () {
            Route::get('/', [KarirController::class, 'index'])->name('index');
            Route::get('/create', [KarirController::class, 'create'])->name('create');
            Route::post('/', [KarirController::class, 'store'])->name('store');

            Route::get('/trash', [KarirController::class, 'trashed'])->name('trashed');
            Route::delete('/trash/empty', [KarirController::class, 'emptyTrash'])->name('empty-trash');
            Route::patch('/trash/{id}/restore', [KarirController::class, 'restore'])->name('restore');
            Route::delete('/trash/{id}/force', [KarirController::class, 'force-delete'])->name('force-delete');

            Route::get('/{karir}/edit', [KarirController::class, 'edit'])->name('edit');
            Route::put('/{karir}', [KarirController::class, 'update'])->name('update');
            Route::delete('/{karir}', [KarirController::class, 'destroy'])->name('destroy');
            Route::patch('/{karir}/toggle', [KarirController::class, 'toggle'])->name('toggle');
        });

        Route::prefix('akademik')->name('akademik.')->group(function () {
            Route::get('/', [AkademikController::class, 'index'])->name('index');
            Route::get('/create', [AkademikController::class, 'create'])->name('create');
            Route::post('/', [AkademikController::class, 'store'])->name('store');

            Route::get('/trash', [AkademikController::class, 'trashed'])->name('trashed');
            Route::delete('/trash/empty', [AkademikController::class, 'emptyTrash'])->name('empty-trash');
            Route::patch('/trash/{id}/restore', [AkademikController::class, 'restore'])->name('restore');
            Route::delete('/trash/{id}/force', [AkademikController::class, 'forceDelete'])->name('force-delete');

            Route::get('/{akademik}/edit', [AkademikController::class, 'edit'])->name('edit');
            Route::put('/{akademik}', [AkademikController::class, 'update'])->name('update');
            Route::delete('/{akademik}', [AkademikController::class, 'destroy'])->name('destroy');
            Route::patch('/{akademik}/toggle', [AkademikController::class, 'toggle'])->name('toggle');
        });

        Route::prefix('fasilitas')->name('fasilitas.')->group(function () {
            Route::get('trashed',            [FasilitasController::class, 'trashed'])->name('trashed');
            Route::post('trashed/empty',     [FasilitasController::class, 'emptyTrash'])->name('empty-trash');
            Route::patch('trashed/{id}/restore', [FasilitasController::class, 'restore'])->name('restore');
            Route::delete('trashed/{id}/force',  [FasilitasController::class, 'forceDelete'])->name('force-delete');

            Route::get('/',           [FasilitasController::class, 'index'])->name('index');
            Route::get('create',      [FasilitasController::class, 'create'])->name('create');
            Route::post('/',          [FasilitasController::class, 'store'])->name('store');
            Route::get('{fasilita}/edit', [FasilitasController::class, 'edit'])->name('edit');
            Route::put('{fasilita}',  [FasilitasController::class, 'update'])->name('update');
            Route::delete('{fasilita}', [FasilitasController::class, 'destroy'])->name('destroy');
            Route::patch('{fasilita}/toggle', [FasilitasController::class, 'toggle'])->name('toggle');
        });

        Route::prefix('kerjasama')->name('kerjasama.')->group(function () {
            Route::get('/', [KerjasamaController::class, 'index'])->name('index');
            Route::get('/create', [KerjasamaController::class, 'create'])->name('create');
            Route::post('/', [KerjasamaController::class, 'store'])->name('store');

            Route::get('/trash', [KerjasamaController::class, 'trashed'])->name('trashed');
            Route::delete('/trash/empty', [KerjasamaController::class, 'emptyTrash'])->name('empty-trash');
            Route::patch('/trash/{id}/restore', [KerjasamaController::class, 'restore'])->name('restore');
            Route::delete('/trash/{id}/force', [KerjasamaController::class, 'forceDelete'])->name('force-delete');

            Route::get('/{kerjasama}/edit', [KerjasamaController::class, 'edit'])->name('edit');
            Route::put('/{kerjasama}', [KerjasamaController::class, 'update'])->name('update');
            Route::delete('/{kerjasama}', [KerjasamaController::class, 'destroy'])->name('destroy');
            Route::patch('/{kerjasama}/toggle', [KerjasamaController::class, 'toggle'])->name('toggle');
        });

        // Lembaga 
        Route::prefix('lppm')->name('lppm.')->group(function () {
            Route::get('/', [LppmController::class, 'index'])->name('index');
            Route::get('/create', [LppmController::class, 'create'])->name('create');
            Route::post('/', [LppmController::class, 'store'])->name('store');

            Route::get('/trash', [LppmController::class, 'trashed'])->name('trashed');
            Route::delete('/trash/empty', [LppmController::class, 'emptyTrash'])->name('empty-trash');
            Route::patch('/trash/{id}/restore', [LppmController::class, 'restore'])->name('restore');
            Route::delete('/trash/{id}/force', [LppmController::class, 'forceDelete'])->name('force-delete');

            Route::get('/{lppm}/edit', [LppmController::class, 'edit'])->name('edit');
            Route::put('/{lppm}', [LppmController::class, 'update'])->name('update');
            Route::delete('/{lppm}', [LppmController::class, 'destroy'])->name('destroy');
            Route::patch('/{lppm}/toggle', [LppmController::class, 'toggle'])->name('toggle');
        });

        Route::prefix('lpm')->name('lpm.')->group(function () {
            Route::get('/', [LpmController::class, 'index'])->name('index');
            Route::get('/create', [LpmController::class, 'create'])->name('create');
            Route::post('/', [LpmController::class, 'store'])->name('store');

            Route::get('/trash', [LpmController::class, 'trashed'])->name('trashed');
            Route::delete('/trash/empty', [LpmController::class, 'emptyTrash'])->name('empty-trash');
            Route::patch('/trash/{id}/restore', [LpmController::class, 'restore'])->name('restore');
            Route::delete('/trash/{id}/force', [LpmController::class, 'forceDelete'])->name('force-delete');

            Route::get('/{lpm}/edit', [LpmController::class, 'edit'])->name('edit');
            Route::put('/{lpm}', [LpmController::class, 'update'])->name('update');
            Route::delete('/{lpm}', [LpmController::class, 'destroy'])->name('destroy');
            Route::patch('/{lpm}/toggle', [LpmController::class, 'toggle'])->name('toggle');
        });

        /*
        | Informasi
        */
        Route::resource('berita', BeritaController::class)->except(['show']);
        Route::patch('berita/{berita}/toggle', [BeritaController::class, 'toggle'])
            ->name('berita.toggle');
        Route::post('berita/{id}/restore', [BeritaController::class, 'restore'])
            ->name('berita.restore');
        Route::delete('berita/{id}/force', [BeritaController::class, 'forceDestroy'])
            ->name('berita.force-destroy');

        Route::resource('kegiatan', KegiatanController::class)->except(['show']);
        Route::patch('kegiatan/{kegiatan}/toggle', [KegiatanController::class, 'toggle'])
            ->name('kegiatan.toggle');
        Route::post('/{id}/restore', [KegiatanController::class, 'restore'])
            ->whereNumber('id')
            ->name('restore');
        Route::delete('/{id}/force-delete', [KegiatanController::class, 'forceDelete'])
            ->whereNumber('id')
            ->name('force-delete');

        // Faq
        Route::get('faq/trash', [FaqController::class, 'trash'])
            ->name('faq.trash');
        Route::patch('faq/{id}/restore', [FaqController::class, 'restore'])
            ->name('faq.restore');
        Route::delete('faq/{id}/force-delete', [FaqController::class, 'forceDelete'])
            ->name('faq.force-delete');

        Route::resource('faq', FaqController::class)->except(['show']);
        Route::patch('faq/{faq}/toggle', [FaqController::class, 'toggle'])
            ->name('faq.toggle');

        // Report
        Route::prefix('report')->name('report.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::get('/export', [ReportController::class, 'export'])->middleware('throttle:10,1')->name('export');
        });

        /*
        | Sistem (placeholder view — pastikan file blade ada)
        */
        Route::prefix('users')->group(function () {
            Route::get('/', [UserManagementController::class, 'index'])->name('users');
            Route::post('/', [UserManagementController::class, 'store'])->name('users.store');
            Route::patch('/{user}/role', [UserManagementController::class, 'updateRole'])->name('users.role');
            Route::patch('/{user}/password', [UserManagementController::class, 'resetPassword'])->name('users.password');
            Route::delete('/{user}/sessions', [UserManagementController::class, 'revokeSessions'])->name('users.revoke');
            Route::delete('/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
        });

        Route::prefix('account')->name('account.')->group(function () {
            Route::get('/', [AccountController::class, 'index'])->name('index');
            Route::patch('/profile', [AccountController::class, 'updateProfile'])->name('profile');
            Route::patch('/password', [AccountController::class, 'updatePassword'])->name('password');
        });

        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [SettingController::class, 'index'])->name('index');
        });

        Route::get('/calendar', [AcademicCalendarController::class, 'index'])->name('calendar');
        Route::prefix('calendar')->name('calendar.')->group(function () {
            Route::post('/', [AcademicCalendarController::class, 'store'])->name('store');
            Route::get('/template', [AcademicCalendarController::class, 'downloadTemplate'])->name('template');
            Route::post('/import', [AcademicCalendarController::class, 'import'])->name('import');
            Route::put('/{event}', [AcademicCalendarController::class, 'update'])->name('update');
            Route::delete('/{event}', [AcademicCalendarController::class, 'destroy'])->name('destroy');
        });
    });
