<?php
require_once __DIR__ . '/config.php';
// $pageTitle dan $pageDesc opsional, disetel oleh masing-masing halaman sebelum include ini
if (!isset($pageTitle)) { $pageTitle = $siteName; }
if (!isset($pageDesc))  { $pageDesc  = $siteDesc; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle) ?> | <?= htmlspecialchars($siteName) ?></title>
<meta name="description" content="<?= htmlspecialchars($pageDesc) ?>">
<link rel="icon" href="assets/img/roundel.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="skip-link"><a href="#konten">Langsung ke konten</a></div>

<div class="topbar">
    <div class="wrap topbar-inner">
        <div class="topbar-left">
            <span>Markas Besar TNI Angkatan Udara, Cilangkap, Jakarta Timur</span>
        </div>
        <div class="topbar-right">
            <a href="mailto:humas@tni-au.mil.id">humas@tni-au.mil.id</a>
            <span class="dot">•</span>
            <a href="kontak.php">Pengaduan Publik</a>
        </div>
    </div>
</div>

<header class="site-header" id="siteHeader">
    <div class="wrap navbar">
        <a href="index.php" class="brand">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 48 48" width="42" height="42">
                    <circle cx="24" cy="24" r="22" fill="none" stroke="#C9A544" stroke-width="1.5"/>
                    <circle cx="24" cy="24" r="16" fill="none" stroke="#C9A544" stroke-width="1"/>
                    <path d="M24 8 L28 22 L44 24 L28 26 L24 40 L20 26 L4 24 L20 22 Z" fill="#C9A544"/>
                    <circle cx="24" cy="24" r="4" fill="#0A1628"/>
                </svg>
            </span>
            <span class="brand-text">
                <strong>TNI Angkatan Udara</strong>
                <em>Swa Bhuwana Paksa</em>
            </span>
        </a>

        <button class="nav-toggle" id="navToggle" aria-label="Buka menu navigasi" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>

        <nav class="nav-menu" id="navMenu">
            <ul>
                <?php foreach ($navItems as $file => $label): ?>
                <li>
                    <a href="<?= $file ?>" class="<?= isActivePage($file) ?>"><?= htmlspecialchars($label) ?></a>
                </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </div>
    <div class="nav-progress" id="navProgress"></div>
</header>

<main id="konten">
