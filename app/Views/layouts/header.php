<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= $meta_description ?? 'Organisasi yang bergerak untuk membangun komunitas dan menciptakan dampak positif.' ?>">
    <title><?= $title ?? 'Organisasi' ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Main CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

<!-- Navbar -->
<nav class="navbar" role="navigation" aria-label="Main navigation">
    <div class="container">
        <a href="<?= base_url('/') ?>" class="navbar-brand">
            <div class="logo-icon">&#9670;</div>
            <span><?= $org_name ?? 'Organisasi' ?></span>
        </a>

        <ul class="navbar-menu">
            <li><a href="#beranda">Beranda</a></li>
            <li><a href="#tentang">Tentang</a></li>
            <li><a href="#program">Program</a></li>
            <li><a href="#tim">Tim</a></li>
            <li><a href="#kontak" class="btn btn-primary">Hubungi Kami</a></li>
        </ul>

        <div class="navbar-toggle" aria-label="Toggle menu" role="button" tabindex="0">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</nav>
