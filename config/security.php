<?php
declare(strict_types=1);

if (!function_exists('send_security_headers')) {
    function send_security_headers(): void
    {
        if (headers_sent()) {
            return;
        }

        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' https://cdn.tailwindcss.com",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
            "font-src 'self' https://fonts.gstatic.com",
            "img-src 'self' data:",
            "connect-src 'self'",
            "frame-ancestors 'self'",
            "base-uri 'self'",
            "form-action 'self'"
        ]);

        header("Content-Security-Policy: {$csp}");
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    }
}

if (!function_exists('enforce_get_only')) {
    function enforce_get_only(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        if (!in_array($method, ['GET', 'HEAD'], true)) {
            http_response_code(405);
            header('Allow: GET, HEAD');
            exit('Method Not Allowed');
        }
    }
}

if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('read_json_file')) {
    function read_json_file(string $filename): array
    {
        $dataDir = realpath(ROOT_PATH . '/data');
        if ($dataDir === false) {
            return [];
        }

        $target = realpath($dataDir . DIRECTORY_SEPARATOR . basename($filename));
        if ($target === false || strpos($target, $dataDir . DIRECTORY_SEPARATOR) !== 0 || !is_file($target)) {
            return [];
        }

        $raw = file_get_contents($target);
        if ($raw === false) {
            return [];
        }

        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }
}

enforce_get_only();
send_security_headers();

// ==============================================================================
// HIGH-SECURITY HARDENING HELPERS (TI 1D REG BJM)
// ==============================================================================
if (!headers_sent()) {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('X-Permitted-Cross-Domain-Policies: none');
    header('Cross-Origin-Opener-Policy: same-origin');
    header('Cross-Origin-Resource-Policy: same-origin');
    header("Permissions-Policy: accelerometer=(), autoplay=(), camera=(), display-capture=(), encrypted-media=(), fullscreen=(self), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), midi=(), payment=(), picture-in-picture=(), publickey-credentials-get=(), usb=()");
}

function safe_external_url(string $url, string $fallback = '#'): string {
    $trimmed = trim($url);
    if ($trimmed === '') {
        return $fallback;
    }
    $parts = parse_url($trimmed);
    $scheme = strtolower((string) ($parts['scheme'] ?? ''));
    if (in_array($scheme, ['https', 'http'], true)) {
        return $trimmed;
    }
    return $fallback;
}

function safe_relative_asset(string $relPath): string {
    $clean = ltrim(str_replace('\\', '/', trim($relPath)), '/');
    if ($clean === '' || str_contains($clean, '..')) {
        return '';
    }
    return $clean;
}
