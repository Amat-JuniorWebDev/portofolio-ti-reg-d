<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_once ROOT_PATH . '/config/security.php';

$activePage = 'jadwal';
$pageTitle = 'Jadwal Kuliah — TI 1D Reg BJM';
$pageDescription = 'Jadwal perkuliahan mingguan Semester Ganjil 2026/2027 kelas TI 1D Reg BJM UNISKA MAB dalam waktu WITA.';
$pageCss = 'jadwal.css';

$witaZone = new DateTimeZone('Asia/Makassar');
$nowWita = new DateTimeImmutable('now', $witaZone);

$hariMap = [
    1 => 'Senin',
    2 => 'Selasa',
    3 => 'Rabu',
    4 => 'Kamis',
    5 => 'Jumat',
    6 => 'Sabtu',
    7 => 'Minggu',
];

$bulanMap = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember',
];

$hariIniNama = $hariMap[(int) $nowWita->format('N')] ?? 'Senin';
$hariIniKey = strtolower($hariIniNama);
$tanggalWitaAwal = 'Hari Ini: '
    . $hariIniNama . ', '
    . $nowWita->format('d') . ' '
    . ($bulanMap[(int) $nowWita->format('n')] ?? 'Januari') . ' '
    . $nowWita->format('Y') . ' • '
    . $nowWita->format('H:i:s') . ' WITA';

$jadwalData = read_json_file('jadwal.json');
$daftarHari = [
    'senin' => 'Senin',
    'selasa' => 'Selasa',
    'rabu' => 'Rabu',
    'kamis' => 'Kamis',
    'jumat' => 'Jumat',
    'sabtu' => 'Sabtu',
];

$defaultFilter = array_key_exists($hariIniKey, $daftarHari) ? $hariIniKey : 'senin';
$defaultHasItems = !empty($jadwalData[$defaultFilter]) && is_array($jadwalData[$defaultFilter]);

$jadwalPerHari = [];
foreach ($daftarHari as $dayKey => $dayLabel) {
    $rawItems = (!empty($jadwalData[$dayKey]) && is_array($jadwalData[$dayKey])) ? $jadwalData[$dayKey] : [];
    $formattedItems = [];

    foreach ($rawItems as $item) {
        if (!is_array($item)) {
            continue;
        }

        $waktuTampil = trim((string) ($item['waktu'] ?? '-'));
        if ($waktuTampil !== '-' && stripos($waktuTampil, 'WITA') === false) {
            $waktuTampil .= ' WITA';
        }

        $metaLeftParts = array_filter([
            trim((string) ($item['sks'] ?? '')),
            trim((string) ($item['badge'] ?? '')),
        ], static fn (string $v): bool => $v !== '');

        $subParts = array_filter([
            trim((string) ($item['kode'] ?? '')),
            trim((string) ($item['deskripsi'] ?? ($item['keterangan'] ?? ''))),
        ], static fn (string $v): bool => $v !== '');

        $formattedItems[] = [
            'waktu' => $waktuTampil,
            'meta_left' => implode(' • ', $metaLeftParts),
            'matkul' => trim((string) ($item['matkul'] ?? 'Mata Kuliah')),
            'sub_text' => implode(' • ', $subParts),
            'dosen' => trim((string) ($item['dosen'] ?? '-')),
            'ruangan' => trim((string) ($item['ruangan'] ?? '-')),
        ];
    }

    $jadwalPerHari[] = [
        'key' => $dayKey,
        'label' => $dayLabel,
        'is_today' => ($dayKey === $hariIniKey),
        'is_visible' => ($dayKey === $defaultFilter),
        'has_items' => !empty($formattedItems),
        'items' => $formattedItems,
    ];
}