<?php
$pageTitle = $pageTitle ?? APP_NAME;
$pageDescription = $pageDescription ?? APP_TAGLINE;
$pageCss = $pageCss ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:type" content="website">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset_url('images/brand/logo-kelas.png')) ?>?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= e(asset_url('images/brand/logo-kelas.png')) ?>?v=2">

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config" src="<?= e(asset_url('js/tailwind-config.js')) ?>"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">

    <link rel="stylesheet" href="<?= e(asset_url('css/style.css')) ?>">
    <?php if ($pageCss !== ''): ?>
        <link rel="stylesheet" href="<?= e(asset_url('css/' . $pageCss)) ?>?v=10">
    <?php endif; ?>
</head>