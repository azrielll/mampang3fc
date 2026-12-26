<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');

        $devSources = $this->devAssetSources();

        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval'" . $devSources,
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com" . $devSources,
            "font-src 'self' data: https://fonts.gstatic.com" . $devSources,
            "img-src 'self' data: blob:" . $devSources,
            "connect-src 'self'" . $devSources,
            "frame-ancestors 'self'",
            "base-uri 'self'",
            "form-action 'self'",
        ]);

        $response->headers->set('Content-Security-Policy', $csp);

        if ($request->isSecure() || app()->environment('production')) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }

    /**
     * Izinkan aset Vite dev server saat development (baca URL dari public/hot),
     * supaya CSP tidak memblokir CSS/JS walau host-nya IPv6 (mis. [::1]:5173).
     */
    protected function devAssetSources(): string
    {
        if (! app()->environment('local')) {
            return '';
        }

        $hotFile = public_path('hot');

        if (! is_file($hotFile)) {
            return '';
        }

        $hotUrl = trim((string) file_get_contents($hotFile));

        if ($hotUrl === '') {
            return '';
        }

        $origins = [$hotUrl];

        $parts = parse_url($hotUrl);
        if (! empty($parts['host'])) {
            $scheme = $parts['scheme'] ?? 'http';
            $host = $parts['host'];

            if (str_contains($host, ':') && ! str_starts_with($host, '[')) {
                $host = '[' . $host . ']';
            }

            $port = isset($parts['port']) ? ':' . $parts['port'] : '';

            $origins[] = $scheme . '://' . $host . $port;
            $origins[] = 'ws://' . $host . $port;
            $origins[] = 'wss://' . $host . $port;
        }

        $origins = array_values(array_unique(array_filter($origins)));

        return ' ' . implode(' ', $origins);
    }
}
