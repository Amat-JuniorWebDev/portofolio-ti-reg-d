<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Makassar');

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}

if (!defined('APP_NAME')) {
    define('APP_NAME', 'TI 1D Reg BJM');
}

if (!defined('APP_TAGLINE')) {
    define('APP_TAGLINE', 'Web Portofolio Kelas Teknik Informatika 1D Reguler Banjarmasin — UNISKA MAB');
}

if (!defined('BASE_URL')) {
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    if (preg_match('#/pages$#', $scriptDir)) {
        $scriptDir = dirname($scriptDir);
    }
    $baseUrl = rtrim($scriptDir, '/');
    if ($baseUrl === '/' || $baseUrl === '.') {
        $baseUrl = '';
    }
    define('BASE_URL', $baseUrl);
}

if (!function_exists('asset_url')) {
    function asset_url(string $path): string
    {
        return rtrim(BASE_URL, '/') . '/assets/' . ltrim($path, '/');
    }
}

if (!function_exists('page_url')) {
    function page_url(string $path = ''): string
    {
        $clean = ltrim($path, '/');
        return rtrim(BASE_URL, '/') . '/' . $clean;
    }
}