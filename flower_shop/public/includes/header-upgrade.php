<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Mettre à jour le header pour inclure les nouvelles fonctionnalités
$wishlist_count = 0;
if (is_logged_in()) {
    $stmt = $mysqli->prepare("SELECT COUNT(*) FROM wishlists WHERE utilisateur_id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $wishlist_count = $stmt->get_result()->fetch_row()[0];
}

$panier_count = 0;
if (isset($_SESSION['panier'])) {
    foreach ($_SESSION['panier'] as $item) {
        $panier_count += $item['quantite'];
    }
}

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Flora Flower Shop</title>
    <meta name="description" content="Boutique florale premium avec bouquets artisanaux, livraison express et service client exceptionnel." />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>../style.css" />
    <style>
        /* Enhanced Navigation */
        .site-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            z-index: 1000;
            transition: all 0.3s ease;
            padding: 15px 0;
        }
        
        .site-header.scrolled {
            background: rgba(255,255,255,0.98);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            padding: 10px 0;
        }
        
        .header-nav {
            display: flex;
            align-items: center;
            gap: 30px;
        }
        
        .header-nav a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: color 0.3s ease;
            position: relative;
        }
        
        .header-nav a:hover {
            color: #d4a373;
        }
        
        .header-nav a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #d4a373;
            transition: width 0.3s ease;
        }
        
        .header-nav a:hover::after {
            width: 100%;
        }
        
        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .header-icon-btn {
            position: relative;
            background: none;
            border: none;
            font-size: 1.3rem;
            cursor: pointer;
            padding: 8px;
            border-radius: 50%;
            transition: all 0.3s ease;
        }
        
        .header-icon-btn:hover {
            background: #f5f5f5;
            transform: translateY(-2px);
        }
        
        .badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ff6b6b;
            color: white;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: 600;
        }
        
        .search-bar {
            display: flex;
            align-items: center;
            background: #f8f9fa;
            border-radius: 25px;
            padding: 8px 20px;
            min-width: 300px;
            transition: all 0.3s ease;
        }
        
        .search-bar:focus-within {
            background: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .search-bar input {
            border: none;
            background: none;
            outline: none;
            flex: 1;
            padding: 5px;
            font-size: 14px;
        }
        
        .search-bar button {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.1rem;
            color: #666;
        }
        
        /* Flash Messages Enhanced */
        .flash-container {
            position: fixed;
            top: 100px;
            right: 20px;
            z-index: 9999;
        }
        
        .flash {
            padding: 15px 25px;
            border-radius: 12px;
            color: #fff;
            margin-bottom: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            animation: slideInRight 0.4s ease-out;
            max-width: 400px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .flash-success { background: linear-gradient(135deg, #27ae60, #2ecc71); }
        .flash-error { background: linear-gradient(135deg, #e74c3c, #c0392b); }
        .flash-info { background: linear-gradient(135deg, #3498db, #2980b9); }
        
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        /* Mobile Menu Enhanced */
        .mobile-menu {
            position: fixed;
            top: 0;
            right: -100%;
            width: 80%;
            max-width: 400px;
            height: 100vh;
            background: #fff;
            z-index: 2000;
            transition: right 0.3s ease;
            box-shadow: -5px 0 20px rgba(0,0,0,0.1);
            overflow-y: auto;
        }
        
        .mobile-menu.open {
            right: 0;
        }
        
        .mobile-menu-header {
            padding: 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .mobile-menu-content {
            padding: 20px;
        }
        
        .mobile-menu a {
            display: block;
            padding: 15px 0;
            text-decoration: none;
            color: #333;
            font-weight: 500;
            border-bottom: 1px solid #f0f0f0;
            transition: color 0.3s ease;
        }
        
        .mobile-menu a:hover {
            color: #d4a373;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .search-bar {
                min-width: 200px;
            }
            
            .header-nav {
                display: none;
            }
            
            .site-header {
                padding: 10px 0;
            }
        }
    </style>
</head>
<body>
    <div class="page-grain"></div>
    <div class="hero-blur hero-blur-1"></div>
    <div class="hero-blur hero-blur-2"></div>

    <header class="site-header">
        <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <a href="<?= BASE_URL ?>index.php" class="brand brand-inline" style="display: flex; align-items: center; gap: 10px; text-decoration: none;">
                    <img src="/flower_shop/assets/logo.jpg" alt="Flora Flower Shop logo" style="width: 40px; height: 40px; border-radius: 50%;">
                    <span style="font-family: 'Cormorant Garamond', serif; font-size: 1.5rem; font-weight: 600; color: #333;">Flora</span>
                </a>

                <!-- Desktop Navigation -->
                <nav class="header-nav">
                    <a href="<?= BASE_URL ?>bouquets-upgrade.php">Bouquets</a>
                    <a href="<?= BASE_URL ?>index.php#collections">Collections</a>
                    <a href="<?= BASE_URL ?>index.php#services">Services</a>
                    <a href="<?= BASE_URL ?>index.php#gallery">Galerie</a>
                    <a href="<?= BASE_URL ?>index.php#contact">Contact</a>
                </nav>

                <!-- Search Bar -->
                <div class="search-bar">
                    <input type="text" placeholder="Rechercher un bouquet..." id="header-search">
                    <button onclick="performSearch()">🔍</button>
                </div>

                <!-- Header Actions -->
                <div class="header-actions">
                    <button class="header-icon-btn" onclick="toggleSearch()" title="Recherche">
                        🔍
                    </button>
                    
                    <?php if (is_logged_in()): ?>
                        <button class="header-icon-btn" onclick="location.href='<?= BASE_URL ?>wishlist.php'" title="Wishlist">
                        ❤️
                        <?php if ($wishlist_count > 0): ?>
                            <span class="badge"><?= $wishlist_count ?></span>
                        <?php endif; ?>
                        </button>
                        
                        <button class="header-icon-btn" onclick="location.href='<?= BASE_URL ?>panier-upgrade.php'" title="Panier">
                        🛒
                        <?php if ($panier_count > 0): ?>
                            <span class="badge"><?= $panier_count ?></span>
                        <?php endif; ?>
                        </button>
                        
                        <div class="user-menu" style="position: relative;">
                            <button class="header-icon-btn" onclick="toggleUserMenu()" title="Mon compte">
                                👤
                            </button>
                            <div id="user-dropdown" class="user-dropdown" style="position: absolute; top: 100%; right: 0; background: #fff; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.15); min-width: 200px; display: none;">
                                <a href="<?= BASE_URL ?>profil.php" style="display: block; padding: 12px 20px; text-decoration: none; color: #333; border-bottom: 1px solid #f0f0f0;">Mon profil</a>
                                <a href="<?= BASE_URL ?>mes-commandes.php" style="display: block; padding: 12px 20px; text-decoration: none; color: #333; border-bottom: 1px solid #f0f0f0;">Mes commandes</a>
                                <a href="<?= BASE_URL ?>wishlist.php" style="display: block; padding: 12px 20px; text-decoration: none; color: #333; border-bottom: 1px solid #f0f0f0;">Ma wishlist</a>
                                <?php if (is_admin()): ?>
                                    <a href="<?= BASE_URL ?>admin/dashboard.php" style="display: block; padding: 12px 20px; text-decoration: none; color: #d4a373; font-weight: 600; border-bottom: 1px solid #f0f0f0;">Admin</a>
                                <?php endif; ?>
                                <a href="<?= BASE_URL ?>logout.php" style="display: block; padding: 12px 20px; text-decoration: none; color: #e74c3c;">Déconnexion</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <button class="header-icon-btn" onclick="location.href='<?= BASE_URL ?>wishlist.php'" title="Wishlist">
                        ❤️
                        </button>
                        
                        <button class="header-icon-btn" onclick="location.href='<?= BASE_URL ?>panier-upgrade.php'" title="Panier">
                        🛒
                        <?php if ($panier_count > 0): ?>
                            <span class="badge"><?= $panier_count ?></span>
                        <?php endif; ?>
                        </button>
                        
                        <a href="<?= BASE_URL ?>login.php" class="btn btn-dark" style="padding: 8px 20px; text-decoration: none;">Connexion</a>
                    <?php endif; ?>

                    <button class="menu-toggle" aria-label="Ouvrir le menu" onclick="toggleMobileMenu()" style="display: none; background: none; border: none; cursor: pointer;">
                        <span style="display: block; width: 25px; height: 3px; background: #333; margin: 5px 0; transition: all 0.3s ease;"></span>
                        <span style="display: block; width: 25px; height: 3px; background: #333; margin: 5px 0; transition: all 0.3s ease;"></span>
                        <span style="display: block; width: 25px; height: 3px; background: #333; margin: 5px 0; transition: all 0.3s ease;"></span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobile-menu">
        <div class="mobile-menu-header">
            <div class="brand brand-inline" style="display: flex; align-items: center; gap: 10px;">
                <img src="/flower_shop/assets/logo.jpg" alt="Flora Flower Shop logo" style="width: 30px; height: 30px; border-radius: 50%;">
                <span style="font-family: 'Cormorant Garamond', serif; font-size: 1.2rem; font-weight: 600; color: #333;">Flora</span>
            </div>
            <button onclick="toggleMobileMenu()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer;">×</button>
        </div>
        <div class="mobile-menu-content">
            <a href="<?= BASE_URL ?>bouquets-upgrade.php">🌸 Bouquets</a>
            <a href="<?= BASE_URL ?>wishlist.php">❤️ Ma Wishlist</a>
            <a href="<?= BASE_URL ?>panier-upgrade.php">🛒 Mon Panier</a>
            <a href="<?= BASE_URL ?>index.php#collections">Collections</a>
            <a href="<?= BASE_URL ?>index.php#services">Services</a>
            <a href="<?= BASE_URL ?>index.php#gallery">Galerie</a>
            <a href="<?= BASE_URL ?>index.php#contact">Contact</a>
            <?php if (is_logged_in()): ?>
                <a href="<?= BASE_URL ?>profil.php">👤 Mon Profil</a>
                <a href="<?= BASE_URL ?>mes-commandes.php">📦 Mes Commandes</a>
                <?php if (is_admin()): ?>
                    <a href="<?= BASE_URL ?>admin/dashboard.php" style="color: #d4a373;">⚙️ Admin</a>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>logout.php" style="color: #e74c3c;">🚪 Déconnexion</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>login.php">🔐 Connexion</a>
                <a href="<?= BASE_URL ?>register.php">✏️ Inscription</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($flash): ?>
    <div class="flash-container">
        <div class="flash flash-<?= $flash['type'] ?>">
            <span style="font-size: 1.2rem;">
                <?= $flash['type'] === 'success' ? '✅' : ($flash['type'] === 'error' ? '❌' : 'ℹ️') ?>
            </span>
            <span><?= $flash['message'] ?></span>
        </div>
    </div>
    <?php endif; ?>

<script>
// Enhanced Header Functions
function toggleMobileMenu() {
    const menu = document.getElementById('mobile-menu');
    menu.classList.toggle('open');
    document.body.style.overflow = menu.classList.contains('open') ? 'hidden' : '';
}

function toggleUserMenu() {
    const dropdown = document.getElementById('user-dropdown');
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
}

function performSearch() {
    const searchTerm = document.getElementById('header-search').value.trim();
    if (searchTerm) {
        location.href = `<?= BASE_URL ?>bouquets-upgrade.php?search=${encodeURIComponent(searchTerm)}`;
    }
}

function toggleSearch() {
    const searchInput = document.getElementById('header-search');
    searchInput.focus();
    searchInput.select();
}

// Close dropdowns when clicking outside
document.addEventListener('click', function(e) {
    if (!e.target.closest('.user-menu')) {
        document.getElementById('user-dropdown').style.display = 'none';
    }
});

// Search on Enter key
document.getElementById('header-search').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        performSearch();
    }
});

// Mobile menu toggle animation
document.querySelector('.menu-toggle').addEventListener('click', function() {
    this.classList.toggle('active');
    const spans = this.querySelectorAll('span');
    if (this.classList.contains('active')) {
        spans[0].style.transform = 'rotate(45deg) translateY(8px)';
        spans[1].style.opacity = '0';
        spans[2].style.transform = 'rotate(-45deg) translateY(-8px)';
    } else {
        spans[0].style.transform = '';
        spans[1].style.opacity = '1';
        spans[2].style.transform = '';
    }
});

// Header scroll effect
window.addEventListener('scroll', function() {
    const header = document.querySelector('.site-header');
    header.classList.toggle('scrolled', window.scrollY > 50);
});

// Responsive menu toggle
function checkMobile() {
    const menuToggle = document.querySelector('.menu-toggle');
    const desktopNav = document.querySelector('.header-nav');
    const searchBar = document.querySelector('.search-bar');
    
    if (window.innerWidth <= 768) {
        menuToggle.style.display = 'block';
        desktopNav.style.display = 'none';
        searchBar.style.display = 'none';
    } else {
        menuToggle.style.display = 'none';
        desktopNav.style.display = 'flex';
        searchBar.style.display = 'flex';
    }
}

window.addEventListener('resize', checkMobile);
checkMobile();
</script>
