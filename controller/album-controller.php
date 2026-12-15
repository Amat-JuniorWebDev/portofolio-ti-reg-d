<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_once ROOT_PATH . '/config/security.php';

$activePage = 'album';
$pageTitle = 'Album Dokumentasi — TI 1D Reg BJM';
$pageDescription = 'Arsip visual perkuliahan, praktikum, dan kebersamaan kelas TI 1D Reg BJM.';
$pageCss = 'album.css';

$albumDir = ROOT_PATH . '/assets/images/album';
$allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
$diskFiles = [];

if (is_dir($albumDir)) {
    $entries = scandir($albumDir);
    if (is_array($entries)) {
        foreach ($entries as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            $fullPath = $albumDir . '/' . $entry;
            $ext = strtolower((string) pathinfo($entry, PATHINFO_EXTENSION));
            if (is_file($fullPath) && in_array($ext, $allowedExt, true)) {
                $diskFiles[] = $entry;
            }
        }
        natsort($diskFiles);
        $diskFiles = array_values($diskFiles);
    }
}

if (empty($diskFiles)) {
    $diskFiles = [
        'album-1.jpg',
        'album-2.jpg',
        'album-3.jpg',
        'album-4.jpg',
        'album-5.jpg',
        'album-6.jpg',
    ];
}

// Opsional: jika data/album.json menyimpan kategori untuk nama file terkait
$categoryMap = [];
$jsonRaw = read_json_file('album.json');
$jsonItems = [];
if (is_array($jsonRaw)) {
    if (isset($jsonRaw['items']) && is_array($jsonRaw['items'])) {
        $jsonItems = $jsonRaw['items'];
    } elseif (isset($jsonRaw['photos']) && is_array($jsonRaw['photos'])) {
        $jsonItems = $jsonRaw['photos'];
    } elseif (array_is_list($jsonRaw)) {
        $jsonItems = $jsonRaw;
    }
}

foreach ($jsonItems as $item) {
    if (!is_array($item)) {
        continue;
    }
    $candidate = (string) ($item['src'] ?? $item['image'] ?? $item['foto'] ?? $item['file'] ?? $item['filename'] ?? '');
    $fileName = basename($candidate);
    $rawCat = strtolower(trim((string) ($item['cat'] ?? $item['kategori'] ?? $item['category'] ?? '')));
    if ($fileName !== '' && $rawCat !== '') {
        if (str_contains($rawCat, 'kuliah') || str_contains($rawCat, 'praktikum') || str_contains($rawCat, 'diskusi')) {
            $categoryMap[$fileName] = 'kuliah';
        } elseif (str_contains($rawCat, 'acara') || str_contains($rawCat, 'kampus') || str_contains($rawCat, 'pkkmb') || str_contains($rawCat, 'seminar')) {
            $categoryMap[$fileName] = 'acara';
        } else {
            $categoryMap[$fileName] = 'kebersamaan';
        }
    }
}

$albumPhotos = [];
foreach ($diskFiles as $index => $fileName) {
    $num = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
    $albumPhotos[] = [
        'src' => asset_url('images/album/' . rawurlencode($fileName)),
        'alt' => 'Dokumentasi TI 1D Reg BJM ' . $num,
        'cat' => $categoryMap[$fileName] ?? 'semua',
    ];
}

$totalPhotos = count($albumPhotos);
$activePhoto = $albumPhotos[0];
$prevPhoto = $albumPhotos[($totalPhotos - 1) % $totalPhotos];
$nextPhoto = $albumPhotos[1 % $totalPhotos];
$initialCounter = '01 / ' . str_pad((string) $totalPhotos, 2, '0', STR_PAD_LEFT);