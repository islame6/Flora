<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

if (!is_logged_in()) {
    redirect('login.php', "Veuillez vous connecter pour voir votre wishlist.", "error");
}

$user_id = $_SESSION['user_id'];

// Récupérer la wishlist
$query = "
    SELECT w.*, b.nom, b.prix, b.image, b.description, b.stock, c.nom as categorie_nom
    FROM wishlists w
    JOIN bouquets b ON w.bouquet_id = b.id
    LEFT JOIN categories c ON b.categorie_id = c.id
    WHERE w.utilisateur_id = ? AND b.actif = 1
    ORDER BY w.date_ajout DESC
";
$stmt = $mysqli->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$wishlist_items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/includes/header.php';
?>

<main style="padding: 150px 20px 100px; min-height: 80vh;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 50px;">
            <div>
                <p class="eyebrow">ma sélection</p>
                <h2 class="section-title">Ma Wishlist</h2>
            </div>
            <a href="bouquets-upgrade.php" class="text-link">Continuer mes achats</a>
        </div>

        <?php if (empty($wishlist_items)): ?>
            <div style="text-align: center; padding: 80px 20px; background: #fff; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <div style="font-size: 4rem; margin-bottom: 20px;">❤️</div>
                <h3 style="margin-bottom: 15px; color: #333;">Votre wishlist est vide</h3>
                <p style="color: #666; margin-bottom: 30px;">Ajoutez vos bouquets favoris pour ne plus les perdre de vue !</p>
                <a href="bouquets-upgrade.php" class="btn btn-dark">Découvrir nos bouquets</a>
            </div>
        <?php else: ?>
            <div class="wishlist-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <?php foreach ($wishlist_items as $item): ?>
                    <article class="wishlist-item" style="background: #fff; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); position: relative;">
                        <!-- Bouton supprimer -->
                        <button onclick="removeFromWishlist(<?= $item['bouquet_id'] ?>, this)" 
                                style="position: absolute; top: 15px; right: 15px; background: rgba(255,255,255,0.9); border: none; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; z-index: 10; transition: all 0.3s ease;"
                                onmouseover="this.style.background='#ff6b6b'"
                                onmouseout="this.style.background='rgba(255,255,255,0.9)'">
                            <span style="font-size: 18px;">✕</span>
                        </button>

                        <div style="height: 220px; overflow: hidden;">
                            <?php 
                            $image_path = $item['image'] ?: 'service-1.jpg';
                            $full_upload_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/uploads/' . $image_path;
                            $full_assets_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/' . $image_path;
                            
                            if (!empty($item['image']) && file_exists($full_upload_path)) {
                                $image_src = '/flower_shop/assets/uploads/' . $image_path;
                            } elseif (file_exists($full_assets_path)) {
                                $image_src = '/flower_shop/assets/' . $image_path;
                            } else {
                                $image_src = '/flower_shop/assets/service-1.jpg';
                            }
                            ?>
                            <img src="<?= $image_src ?>" 
                                 alt="<?= htmlspecialchars($item['nom']) ?>" 
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        </div>

                        <div style="padding: 25px;">
                            <h3 style="margin: 0 0 10px; font-size: 1.2rem; line-height: 1.3;"><?= htmlspecialchars($item['nom']) ?></h3>
                            <p style="color: #666; font-size: 0.9rem; margin: 0 0 15px;"><?= htmlspecialchars($item['categorie_nom'] ?? 'Toutes catégories') ?></p>
                            
                            <p style="color: #666; margin-bottom: 20px; line-height: 1.5; font-size: 0.9rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                <?= htmlspecialchars($item['description']) ?>
                            </p>

                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                                <span style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; color: #d4a373; font-weight: 600;">
                                    <?= format_price($item['prix']) ?>
                                </span>
                                <span style="font-size: 0.85rem; color: <?= $item['stock'] > 0 ? '#2ecc71' : '#e74c3c' ?>;">
                                    <?= $item['stock'] > 0 ? 'En stock' : 'Rupture' ?>
                                </span>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                <a href="bouquet-detail.php?id=<?= $item['bouquet_id'] ?>" class="btn btn-light" style="text-align: center; padding: 12px;">Voir détails</a>
                                <form action="panier-ajouter.php" method="POST" style="margin: 0;">
                                    <input type="hidden" name="bouquet_id" value="<?= $item['bouquet_id'] ?>">
                                    <button type="submit" class="btn btn-dark" style="width: 100%; padding: 12px;" <?= $item['stock'] == 0 ? 'disabled' : '' ?>>
                                        <?= $item['stock'] == 0 ? 'Indisponible' : 'Ajouter' ?>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- Actions groupées -->
            <div style="margin-top: 50px; text-align: center; background: #fcf8f5; padding: 30px; border-radius: 20px;">
                <p style="margin-bottom: 20px; color: #666;">
                    <?= count($wishlist_items) ?> article(s) dans votre wishlist
                </p>
                <div style="display: flex; gap: 15px; justify-content: center;">
                    <button onclick="addAllToCart()" class="btn btn-dark">Ajouter tout au panier</button>
                    <button onclick="clearWishlist()" class="btn btn-light">Vider la wishlist</button>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
function removeFromWishlist(bouquetId, button) {
    fetch('wishlist-toggle.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({bouquet_id: bouquetId})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Animation de suppression
            const item = button.closest('.wishlist-item');
            item.style.transition = 'all 0.3s ease';
            item.style.opacity = '0';
            item.style.transform = 'translateX(-100%)';
            
            setTimeout(() => {
                item.remove();
                // Vérifier si la wishlist est vide
                const remainingItems = document.querySelectorAll('.wishlist-item');
                if (remainingItems.length === 0) {
                    location.reload();
                }
            }, 300);
        }
    });
}

function addAllToCart() {
    const items = document.querySelectorAll('.wishlist-item form');
    let added = 0;
    
    items.forEach(form => {
        form.submit();
        added++;
    });
    
    if (added > 0) {
        window.location.href = 'panier.php';
    }
}

function clearWishlist() {
    if (confirm('Êtes-vous sûr de vouloir vider votre wishlist ?')) {
        fetch('wishlist-clear.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'}
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
