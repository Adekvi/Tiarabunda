<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * Penjaga CSP: view tidak boleh memakai handler inline, javascript: URL, atau
 * <script> inline tanpa nonce, karena semuanya diblokir CSP ketat (tanpa 'unsafe-inline').
 */
class CspTemplatesTest extends TestCase
{
    /** @return array<string,string> path relatif => isi */
    private function views(): array
    {
        $base = dirname(__DIR__, 2) . '/resources/views';
        $out = [];

        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base, RecursiveDirectoryIterator::SKIP_DOTS));
        foreach ($it as $file) {
            if (str_ends_with($file->getFilename(), '.blade.php')) {
                $out[str_replace($base . DIRECTORY_SEPARATOR, '', $file->getPathname())] = file_get_contents($file->getPathname());
            }
        }

        return $out;
    }

    private function cari(string $regex): array
    {
        $found = [];
        foreach ($this->views() as $path => $isi) {
            if (preg_match_all($regex, $isi, $m)) {
                foreach ($m[0] as $hit) {
                    $found[] = $path . ' => ' . substr(trim(preg_replace('/\s+/', ' ', $hit)), 0, 80);
                }
            }
        }

        return $found;
    }

    public function test_tidak_ada_handler_event_inline(): void
    {
        $events = 'click|dblclick|change|submit|input|load|error|keyup|keydown|keypress|mouseover|mouseout|mouseenter|mouseleave|focus|blur';

        $this->assertSame(
            [],
            $this->cari('/\son(?:' . $events . ')\s*=\s*["\']/i'),
            'Ganti handler inline dengan data-* yang ditangani public/js/csp-safe.js'
        );
    }

    public function test_tidak_ada_url_javascript(): void
    {
        $this->assertSame([], $this->cari('/(?:href|src|action|formaction)\s*=\s*["\']\s*javascript:/i'));
    }

    public function test_script_inline_wajib_nonce(): void
    {
        // <script> tanpa src, tanpa type JSON, dan tanpa nonce
        $this->assertSame(
            [],
            $this->cari('/<script(?![^>]*(?:nonce|\ssrc\s*=|application\/json|ld\+json))[^>]*>/i'),
            'Tambahkan: @if (csp_nonce()) nonce="{{ csp_nonce() }}" @endif'
        );
    }
}
