<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Flora Flower Shop</title>
    <meta name="description" content="Site vitrine floral élégant inspiré d'un style éditorial premium, réalisé en PHP, HTML, CSS, JavaScript et GSAP." />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/flower_shop/style.css" />
    <style>
        .page-grain {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 9999;
            opacity: 0.05;
            background-image: url("https://www.transparenttextures.com/patterns/asfalt-dark.png");
        }
        
        .hero-blur {
            position: fixed;
            width: 50vw;
            height: 50vw;
            border-radius: 50%;
            filter: blur(100px);
            z-index: -1;
            opacity: 0.2;
        }
        
        .hero-blur-1 {
            top: -10%;
            right: -10%;
            background: #ffe5ec;
        }
        
        .hero-blur-2 {
            bottom: -10%;
            left: -10%;
            background: #fff0f3;
        }
        /* Flash Messages */
        .flash-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }
        .flash {
            padding: 15px 25px;
            border-radius: 8px;
            color: #fff;
            margin-bottom: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            animation: slideIn 0.3s ease-out;
        }
        .flash-info { background: #3498db; }
        .flash-success { background: #2ecc71; }
        .flash-error { background: #e74c3c; }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        /* Force Hero Images Visible */
        .hero-image {
            background-size: cover !important;
            background-position: center !important;
            background-repeat: no-repeat !important;
            opacity: 1 !important;
            visibility: visible !important;
            display: block !important;
            z-index: 1 !important;
        }
        
        .hero-main {
            background-image: url('/flower_shop/assets/hero-main.jpg') !important;
        }
        
        .hero-card {
            background-image: url('/flower_shop/assets/hero-card.jpg') !important;
        }
        
        /* Service Card Styles */
        .service-content {
            padding: 25px;
        }
        .service-content h3 {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: #2c3e50;
        }
        .service-price {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.4rem;
            color: #d4a373;
            font-weight: 600;
            margin-bottom: 12px;
        }
        .service-description {
            font-size: 0.95rem;
            line-height: 1.5;
            color: #5a6c7d;
            margin-bottom: 20px;
            min-height: 3em;
        }
        .service-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.15);
        }
    </style>
    
    <!-- Preload critical hero images (only on index.php) -->
    <?php if (basename($_SERVER['PHP_SELF']) === 'index.php'): ?>
        <link rel="preload" href="/flower_shop/assets/hero-main.jpg" as="image">
        <link rel="preload" href="/flower_shop/assets/hero-card.jpg" as="image">
    <?php endif; ?>
</head>
<body>
    <?php if ($flash): ?>
    <div class="flash-container">
        <div class="flash flash-<?= $flash['type'] ?>">
            <?= $flash['message'] ?>
        </div>
    </div>
    <script>
        setTimeout(() => {
            const flash = document.querySelector('.flash');
            if (flash) flash.style.opacity = '0';
            setTimeout(() => {
                if (flash) flash.remove();
            }, 500);
        }, 3000);
    </script>
    <?php endif; ?>

    <div class="page-grain"></div>
    <div class="hero-blur hero-blur-1"></div>
    <div class="hero-blur hero-blur-2"></div>

    <header class="site-header">
        <a href="<?= BASE_URL ?>index.php" class="brand brand-inline">
            <img src="/flower_shop/assets/logo.jpg" alt="Flora Flower Shop logo" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
            <span>Flora</span>
        </a>

        <nav class="desktop-nav">
            <a href="<?= BASE_URL ?>index.php#collections">Collections</a>
            <a href="<?= BASE_URL ?>bouquets.php">Nos Bouquets</a>
            <?php if (is_logged_in()): ?>
                <a href="<?= BASE_URL ?>mes-commandes.php">Mes Commandes</a>
                <?php if (is_admin()): ?>
                    <a href="<?= BASE_URL ?>admin/dashboard.php" style="color: #d4a373; font-weight: 600;">Admin</a>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>logout.php">Déconnexion (<?= $_SESSION['user_prenom'] ?>)</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>login.php">Connexion</a>
                <a href="<?= BASE_URL ?>register.php">Inscription</a>
            <?php endif; ?>
        </nav>

        <a href="<?= BASE_URL ?>panier.php" class="header-cta">Panier</a>

        <button class="menu-toggle" aria-label="Ouvrir le menu">
            <span></span>
            <span></span>
        </button>
    </header>

    <div class="mobile-menu">
        <a href="<?= BASE_URL ?>index.php#collections">Collections</a>
        <a href="<?= BASE_URL ?>bouquets.php">Nos Bouquets</a>
        <?php if (is_logged_in()): ?>
            <a href="<?= BASE_URL ?>mes-commandes.php">Mes Commandes</a>
            <?php if (is_admin()): ?>
                <a href="<?= BASE_URL ?>admin/dashboard.php">Admin</a>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>logout.php">Déconnexion</a>
        <?php else: ?>
            <a href="<?= BASE_URL ?>login.php">Connexion</a>
            <a href="<?= BASE_URL ?>register.php">Inscription</a>
        <?php endif; ?>
    </div>
