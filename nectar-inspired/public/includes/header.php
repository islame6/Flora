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
    <link rel="stylesheet" href="<?= BASE_URL ?>../style.css" />
    <style>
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
    </style>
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
            <img src="<?= BASE_URL ?>../assets/logo.jpg" alt="Flora Flower Shop logo">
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
