<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?> — <?= SITE_SLOGAN ?></title>
    <meta name="description" content="Just Us, entreprise béninoise de solutions technologiques et numériques. Développement sur mesure, intégration, cybersécurité et conseil.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Bricolage+Grotesque:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header" id="site-header">
    <div class="container header-inner">
        <a href="#accueil" class="logo">
            <span class="logo-mark">JU</span>
            <span class="logo-text">Just <strong>Us</strong></span>
        </a>

        <nav class="main-nav" id="main-nav">
            <?php foreach ($nav as $anchor => $label): ?>
                <a href="#<?= $anchor ?>" class="nav-link"><?= $label ?></a>
            <?php endforeach; ?>
        </nav>

        <a href="#contact" class="btn btn-primary btn-sm header-cta">Nous contacter</a>

        <button class="burger" id="burger" aria-label="Menu" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>