<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$pageTitle = $pageTitle ?? 'Faculty Profile';
$pageDescription = $pageDescription ?? ('Academic faculty profile for ' . FACULTY_NAME . ', ' . FACULTY_DESIGNATION . ' at ' . FACULTY_INSTITUTION . '.');
$currentPage = $currentPage ?? '';
$bodyClass = $bodyClass ?? '';
$fullTitle = $pageTitle === 'Home'
    ? FACULTY_NAME . ' | Academic Faculty Profile'
    : $pageTitle . ' | ' . FACULTY_NAME;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="author" content="<?= e(FACULTY_NAME) ?> — <?= e(STUDENT_AUTHOR_NAME) ?> (<?= e(STUDENT_AUTHOR_USN) ?>)">
    <meta name="theme-color" content="#0a1f36">
    <meta property="og:title" content="<?= e($fullTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:type" content="profile">
    <title><?= e($fullTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="<?= e($bodyClass) ?>">
<a class="skip-link" href="#main-content">Skip to main content</a>

<header class="site-header" id="site-header">
    <div class="topbar">
        <div class="container topbar-inner">
            <span class="topbar-badge">
                <?= icon('graduation', 'icon icon-sm') ?>
                <span>Academic Faculty Profile &middot; Demonstration Data</span>
            </span>
            <span class="topbar-meta">
                <?= icon('map-pin', 'icon icon-sm') ?>
                <span><?= e(FACULTY_INSTITUTION) ?> &middot; <?= e(FACULTY_LOCATION) ?></span>
            </span>
        </div>
    </div>

    <nav class="navbar" aria-label="Primary navigation">
        <div class="container nav-inner">
            <a class="brand" href="index.php" aria-label="<?= e(FACULTY_NAME) ?> academic profile home">
                <span class="brand-mark" aria-hidden="true">
                    <span><?= e(FACULTY_INITIALS) ?></span>
                </span>
                <span class="brand-text">
                    <strong><?= e(FACULTY_NAME) ?></strong>
                    <small><?= e(FACULTY_DESIGNATION) ?></small>
                </span>
            </a>

            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="main-nav" aria-label="Open navigation menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </button>

            <div class="nav-links" id="main-nav">
                <?php foreach (SITE_NAV_ITEMS as $href => $label): ?>
                    <?php $isActive = $currentPage === $href; ?>
                    <a
                        href="<?= e($href) ?>"
                        class="nav-link<?= $isActive ? ' active' : '' ?>"
                        <?= $isActive ? 'aria-current="page"' : '' ?>
                    ><?= e($label) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </nav>
</header>

<main id="main-content" class="page-main">
