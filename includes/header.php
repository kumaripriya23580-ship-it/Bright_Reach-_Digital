<?php
require_once __DIR__ . '/functions.php';
$current = basename($_SERVER['PHP_SELF'] ?? '');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="BrightReach Digital helps ambitious brands grow through SEO, social media, paid advertising and creative digital strategy.">
  <title><?= e($pageTitle ?? 'BrightReach Digital') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container nav-wrap">
    <a class="brand" href="index.php"><span class="brand-mark">B</span> brightreach<span class="brand-dot">.</span></a>
    <button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false">☰</button>
    <nav class="main-nav">
      <a class="<?= $current==='index.php'?'active':'' ?>" href="index.php">Home</a>
      <a class="<?= $current==='about.php'?'active':'' ?>" href="about.php">About</a>
      <a class="<?= $current==='services.php'?'active':'' ?>" href="services.php">Services</a>
      <a class="<?= $current==='portfolio.php'?'active':'' ?>" href="portfolio.php">Portfolio</a>
      <a class="nav-cta" href="contact.php">Let's talk <span>↗</span></a>
    </nav>
  </div>
</header>
<main>
