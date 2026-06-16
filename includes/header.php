<?php
require_once __DIR__ . '/functions.php';
$siteTitle = getSetting('site_title', 'BICOFISE LTD');
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($pageDescription ?? 'BICOFISE Ltd — Professional Interpretation, Translation, Consultancy, and Bilingual Job Opportunities.') ?>">
    <title><?= e($pageTitle ?? $siteTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <?= $extraHead ?? '' ?>
</head>
<body class="page-<?= e($currentPage) ?>">

<header class="site-header" id="site-header">
    <div class="header-inner">
        <a href="<?= SITE_URL ?>/index.php" class="logo">
            <span class="logo-text">
                <strong>BICOFISE LTD</strong>
                <em>Language & Consultancy Services</em>
            </span>
        </a>

        <nav class="main-nav" id="main-nav">
            <ul>
                <li><a href="<?= SITE_URL ?>/index.php" class="<?= $currentPage === 'index' ? 'active' : '' ?>">Home</a></li>
                <li><a href="<?= SITE_URL ?>/about.php" class="<?= $currentPage === 'about' ? 'active' : '' ?>">About</a></li>
                <li><a href="<?= SITE_URL ?>/interpretation.php" class="<?= $currentPage === 'interpretation' ? 'active' : '' ?>">Interpretation</a></li>
                <li><a href="<?= SITE_URL ?>/consultancy.php" class="<?= $currentPage === 'consultancy' ? 'active' : '' ?>">Consultancy</a></li>
                <li><a href="<?= SITE_URL ?>/translation.php" class="<?= $currentPage === 'translation' ? 'active' : '' ?>">Translation</a></li>
                <li><a href="<?= SITE_URL ?>/jobs.php" class="<?= $currentPage === 'jobs' ? 'active' : '' ?>">Jobs</a></li>
                <li><a href="<?= SITE_URL ?>/contact.php" class="<?= $currentPage === 'contact' ? 'active' : '' ?>">Contact</a></li>
            </ul>
        </nav>

        <button class="hamburger" id="hamburger" aria-label="Open menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>
