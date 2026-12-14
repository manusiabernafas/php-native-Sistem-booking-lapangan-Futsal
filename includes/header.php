<?php
$menu = [
    ['dashboard', 'Beranda', 'home'],
    ['jadwal', 'Jadwal', 'grid'],
    ['booking', 'Booking', 'calendar'],
    ['lapangan', 'Lapangan', 'goal'],
    ['pelanggan', 'Pelanggan', 'users'],
    ['laporan', 'Laporan', 'chart'],
];
if (user()['role'] === 'admin') $menu[] = ['pengaturan', 'Pengaturan', 'settings'];
$current = explode('.', $_GET['page'] ?? 'dashboard')[0];
$flash = flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Dashboard') ?> · <?= e(setting()['nama_usaha'] ?? 'Booking Futsal') ?></title>
    <meta name="theme-color" content="#B8E3FF">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=2">
</head>
<body class="topnav-layout">
<header class="navbar">
    <div class="navbar-inner">
        <a class="nav-brand" href="<?= url('dashboard') ?>">
            <span class="brand-mark"><?= icon('goal', 20) ?></span>
            <span><strong><?= e(setting()['nama_usaha'] ?? 'Booking Futsal') ?></strong><small>Sistem Booking Futsal</small></span>
        </a>
        <button class="icon-btn nav-toggle" type="button" aria-label="Menu navigasi" aria-controls="nav-links" aria-expanded="false"><?= icon('menu') ?></button>
        <nav class="nav-links" id="nav-links" aria-label="Menu pengelola">
            <?php foreach ($menu as [$key, $label, $ic]): ?>
                <a href="<?= url($key) ?>" class="<?= $current === $key ? 'active' : '' ?>"<?= $current === $key ? ' aria-current="page"' : '' ?>><?= icon($ic, 16) ?> <?= $label ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="nav-user">
            <a href="<?= url('publik') ?>" target="_blank" rel="noopener" class="nav-public" title="Jadwal publik untuk pelanggan"><?= icon('external', 16) ?></a>
            <span class="avatar"><?= e(strtoupper(substr(user()['nama'], 0, 1))) ?></span>
            <span class="nav-user-name"><strong><?= e(user()['nama']) ?></strong><small><?= e(ucfirst(user()['role'])) ?></small></span>
            <a href="<?= url('logout') ?>" title="Keluar" class="icon-btn"><?= icon('logout', 16) ?></a>
        </div>
    </div>
</header>
<main class="page">
    <div class="page-head">
        <h1><?= e($title ?? 'Dashboard') ?></h1>
        <div class="topbar-actions"><?= $actions ?? '' ?></div>
    </div>
    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div>
    <?php endif; ?>
