<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class BuildLandingAssets extends Command
{
    protected $signature = 'landing:build-assets {--force : Rebuild even if outputs look fresh}';

    protected $description = 'Build landing CSS/JS bundles offline (jangan di request web)';

    /** CSS yang dipakai homepage saja */
    private array $homeCss = [
        'landing/assets/css/partials/_base.css',
        'landing/assets/css/partials/_nav.css',
        'landing/assets/css/partials/_sections.css',
        'landing/assets/css/partials/_hero.css',
        'landing/assets/css/partials/_berita.css',
        'landing/assets/css/partials/_lokasi.css',
        'landing/assets/css/partials/_testi.css',
        'landing/assets/css/partials/_mitra.css',
        'landing/assets/css/partials/_faq.css',
        'landing/assets/css/partials/_cta.css',
        'landing/assets/css/partials/_footer.css',
        'landing/assets/css/partials/_popup.css',
        'landing/assets/css/partials/_wa-float.css',
        'landing/assets/css/additions.css',
    ];

    /**
     * CSS halaman dalam (bukan home).
     * Core + komponen section dalam + CSS per menu.
     */
    private array $pageCss = [
        // core
        'landing/assets/css/partials/_base.css',
        'landing/assets/css/partials/_nav.css',
        'landing/assets/css/partials/_sections.css',
        'landing/assets/css/partials/_footer.css',
        'landing/assets/css/partials/_popup.css',
        'landing/assets/css/partials/_wa-float.css',
        'landing/assets/css/partials/_legacy-components.css',
        'landing/assets/css/partials/_info.css',
        'landing/assets/css/partials/_prodi.css',
        'landing/assets/css/partials/_fasilitas.css',
        'landing/assets/css/partials/_jalur.css',
        'landing/assets/css/partials/_market.css',
        'landing/assets/css/partials/_why.css',
        'landing/assets/css/partials/_berita.css',
        'landing/assets/css/partials/_faq.css',
        'landing/assets/css/partials/_cta.css',
        // menu-specific
        'landing/menu/profil/sejarah/sej.css',
        'landing/menu/profil/visi/visi.css',
        'landing/menu/profil/struktur/str.css',
        'landing/menu/profil/sambutan/sam.css',
        'landing/menu/pendidikan/program/prog.css',
        'landing/menu/pendidikan/pmb/pmb.css',
        'landing/menu/pendidikan/beasiswa/bea.css',
        'landing/menu/pendidikan/akreditasi/akre.css',
        'landing/menu/layanan/perpus/perpus.css',
        'landing/menu/layanan/kemaha/kemaha.css',
        'landing/menu/layanan/beasiswa/bsw.css',
        'landing/menu/layanan/karier/karier.css',
        'landing/menu/layanan/akademik/aka.css',
        'landing/menu/layanan/fasilitas/fasi.css',
        'landing/menu/layanan/kerjasama/kerja.css',
        'landing/menu/lembaga/lppm/lppm.css',
        'landing/menu/lembaga/lpm/lpm.css',
        'landing/menu/informasi/berita/berita.css',
        'landing/menu/informasi/kegiatan/kegiatan.css',
        'landing/menu/informasi/faq/faq.css',
        'landing/assets/css/additions.css',
    ];

    public function handle(): int
    {
        $this->buildCss($this->homeCss, 'landing/assets/css/bundle-home.min.css');
        $this->buildCss($this->pageCss, 'landing/assets/css/bundle-page.min.css');
        $this->buildJs();

        $this->info('Selesai. Bundle:');
        $this->line('  - public/landing/assets/css/bundle-home.min.css');
        $this->line('  - public/landing/assets/css/bundle-page.min.css');
        $this->line('  - public/landing/assets/js/bundle.min.js');

        return self::SUCCESS;
    }

    private function buildCss(array $relPaths, string $outRel): void
    {
        $combined = '';
        $missing = [];

        foreach ($relPaths as $rel) {
            $full = public_path($rel);
            if (! is_file($full)) {
                $missing[] = $rel;
                continue;
            }

            $content = file_get_contents($full);
            $dirUrl = '/' . trim(dirname($rel), '/') . '/';

            $content = preg_replace_callback(
                '/url\(\s*[\'"]?(?![\'"]?(?:data:|https?:|\/))([^\'")]+)[\'"]?\s*\)/i',
                static function (array $m) use ($dirUrl): string {
                    return 'url("' . $dirUrl . ltrim($m[1], './') . '")';
                },
                $content
            );

            $combined .= "\n/* {$rel} */\n" . $content;
        }

        $combined = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $combined) ?? $combined;
        $combined = preg_replace('/\s+/', ' ', $combined) ?? $combined;

        $outPath = public_path($outRel);
        if (! is_dir(dirname($outPath))) {
            mkdir(dirname($outPath), 0755, true);
        }
        file_put_contents($outPath, trim($combined));

        $sizeKb = number_format(strlen(trim($combined)) / 1024, 1);
        $this->info("CSS → {$outRel} ({$sizeKb} KB)");

        if ($missing !== []) {
            $this->warn('  File CSS tidak ditemukan (dilewati):');
            foreach ($missing as $m) {
                $this->line("    - {$m}");
            }
        }
    }

    private function buildJs(): void
    {
        $homeJs = array_values(array_filter([
            public_path('landing/assets/js/site.js'),
            public_path('landing/assets/js/partials/popup.js'),
            public_path('landing/assets/js/partials/lokasi.js'),
        ], 'is_file'));

        $this->writeJs($homeJs, 'landing/assets/js/bundle.min.js');

        $pageJs = array_values(array_filter([
            public_path('landing/assets/js/partials/beasiswa.js'),
            public_path('landing/assets/js/partials/kerjasama.js'),
            public_path('landing/assets/js/partials/lpm.js'),
            public_path('landing/menu/profil/sejarah/sej.js'),
            public_path('landing/menu/informasi/faq/faq.js'),
        ], 'is_file'));

        $this->writeJs($pageJs, 'landing/assets/js/bundle-page.min.js');
    }

    private function writeJs(array $files, string $outRel): void
    {
        $combined = '';
        foreach ($files as $f) {
            $combined .= "\n;\n" . file_get_contents($f);
        }

        $outPath = public_path($outRel);
        if (! is_dir(dirname($outPath))) {
            mkdir(dirname($outPath), 0755, true);
        }
        file_put_contents($outPath, trim($combined));

        $kb = number_format(strlen(trim($combined)) / 1024, 1);
        $this->info("JS  → {$outRel} ({$kb} KB)");
    }
}
