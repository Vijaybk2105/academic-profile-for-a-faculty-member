<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$pageTitle = $pageTitle ?? 'Faculty Profile';
$currentPage = $currentPage ?? '';
$navItems = [
    'index.php' => 'Home',
    'resume.php' => 'Resume',
    'bio-data.php' => 'Bio-Data',
    'publications.php' => 'Publications',
    'patents.php' => 'Patents',
    'achievements.php' => 'Achievements',
    'contact.php' => 'Contact',
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Academic faculty profile for <?= e(FACULTY_NAME) ?>, a demonstration faculty website.">
    <title><?= e($pageTitle) ?> | <?= e(FACULTY_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<a class="skip-link" href="#main-content">Skip to main content</a>
<header class="site-header">
    <div class="topbar">
        <div class="container topbar-inner">
            <span>Demonstration Academic Profile</span>
            <span><?= e(FACULTY_INSTITUTION) ?></span>
        </div>
    </div>
    <nav class="navbar" aria-label="Primary navigation">
        <div class="container nav-inner">
            <a class="brand" href="index.php" aria-label="<?= e(FACULTY_NAME) ?> profile home">
                <span class="brand-mark">AR</span>
                <span><strong><?= e(FACULTY_NAME) ?></strong><small>Faculty Profile</small></span>
            </a>
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="main-nav">
                <span></span><span></span><span></span>
                <span class="sr-only">Toggle navigation</span>
            </button>
            <div class="nav-links" id="main-nav">
                <?php foreach ($navItems as $href => $label): ?>
                    <a href="<?= e($href) ?>" class="<?= $currentPage === $href ? 'active' : '' ?>" <?= $currentPage === $href ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </nav>
</header>
<main id="main-content">

