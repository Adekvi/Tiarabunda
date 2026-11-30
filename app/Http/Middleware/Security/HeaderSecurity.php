<?php

namespace App\Http\Middleware\Security;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HeaderSecurity
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $nonce = base64_encode(random_bytes(16));
        $request->attributes->set('csp_nonce', $nonce);

        $response = $next($request);

        $production = app()->isProduction();

        $reportEnabled = (bool) config('security.csp_report.enabled');
        $reportUri = config('security.csp_report.uri');

        $csp = [
            "default-src 'self'",
            "script-src 'self' 'nonce-{$nonce}'",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
            "font-src 'self' data: https://fonts.gstatic.com",
            "img-src 'self' data: blob: https:" . ($production ? '' : ' http://localhost:8000 http://127.0.0.1:8000'),
            "frame-src 'self' https://maps.google.com https://www.google.com",
            "connect-src 'self'",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'none'",
        ];

        if ($production) {
            $csp[] = 'upgrade-insecure-requests';
        }

        if ($reportEnabled && $reportUri) {
            $csp[] = "report-uri {$reportUri}";
            $csp[] = 'report-to csp-endpoint';
        }

        $headers = [
            'Content-Security-Policy'           => implode('; ', $csp),
            'X-Content-Type-Options'            => 'nosniff',
            'Referrer-Policy'                   => 'strict-origin-when-cross-origin',
            'Permissions-Policy'                => 'camera=(), microphone=(), geolocation=(), payment=(), usb=(), display-capture=()',
            'Cross-Origin-Opener-Policy'        => 'same-origin',
            'X-XSS-Protection'                  => '0',
            'X-Permitted-Cross-Domain-Policies' => 'none',
            'X-DNS-Prefetch-Control'            => 'off',
            'Origin-Agent-Cluster'              => '?1',
            'X-Frame-Options'                   => 'DENY',
        ];

        $coep = config('security.coep');
        if ($coep) {
            $headers['Cross-Origin-Embedder-Policy'] = $coep;
        }

        $corp = config('security.corp');
        if ($corp) {
            $headers['Cross-Origin-Resource-Policy'] = $corp;
        }

        if ($reportEnabled && $reportUri) {
            $headers['Reporting-Endpoints'] = 'csp-endpoint="' . url($reportUri) . '"';
        }

        if ($production && $request->isSecure()) {
            $hsts = 'max-age=31536000';

            if (config('security.hsts.include_subdomains')) {
                $hsts .= '; includeSubDomains';
            }

            if (config('security.hsts.preload')) {
                $hsts .= '; preload';
            }

            $headers['Strict-Transport-Security'] = $hsts;
        }

        foreach ($headers as $name => $value) {
            $response->headers->set($name, $value);
        }

        return $response;
    }
}
