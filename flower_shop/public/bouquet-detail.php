<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$bouquet_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($bouquet_id <= 0) {
    redirect('bouquets-upgrade.php', "Bouquet non trouvé.", "error");
}

// Récupérer les détails du bouquet
$stmt = $mysqli->prepare("
    SELECT b.*
    FROM bouquets b
    WHERE b.id = ? AND b.actif = 1
");
$stmt->bind_param("i", $bouquet_id);
$stmt->execute();
$bouquet = $stmt->get_result()->fetch_assoc();

if (!$bouquet) {
    redirect('bouquets-upgrade.php', "Bouquet non trouvé.", "error");
}

// Reviews table doesn't exist, setting empty array
$reviews = [];

// Récupérer les bouquets similaires (sans catégorie)
$stmt_similaires = $mysqli->prepare("
    SELECT b.*
    FROM bouquets b
    WHERE b.id != ? AND b.actif = 1 AND b.stock > 0
    ORDER BY RAND()
    LIMIT 4
");
$stmt_similaires->bind_param("i", $bouquet_id);
$stmt_similaires->execute();
$similaires = $stmt_similaires->get_result()->fetch_all(MYSQLI_ASSOC);

// Wishlist table doesn't exist, setting false
$in_wishlist = false;

require_once __DIR__ . '/includes/header.php';
?>

<main style="padding-top: 120px;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 40px 20px;">
        <!-- Breadcrumb -->
        <nav style="margin-bottom: 30px; font-size: 14px; color: #666;">
            <a href="index.php" style="color: #666; text-decoration: none;">Accueil</a>
            <span style="margin: 0 10px;">›</span>
            <a href="bouquets-upgrade.php" style="color: #666; text-decoration: none;">Bouquets</a>
            <span style="margin: 0 10px;">›</span>
            <span style="color: #333; font-weight: 600;"><?= htmlspecialchars($bouquet['nom']) ?></span>
        </nav>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; margin-bottom: 80px;">
            <!-- Images -->
            <div>
                <div style="position: relative; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.1);">
                        <?php 
                        $image_path = $bouquet['image'] ?: 'service-1.jpg';
                        // Check if image exists in uploads first, then fallback to assets
                        $full_upload_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/uploads/' . $image_path;
                        $full_assets_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/' . $image_path;
                        
                        if (!empty($bouquet['image']) && file_exists($full_upload_path)) {
                            $image_src = '/flower_shop/assets/uploads/' . $image_path;
                        } elseif (file_exists($full_assets_path)) {
                            $image_src = '/flower_shop/assets/' . $image_path;
                        } else {
                            // Fallback to a guaranteed default image if both fail
                            $image_src = '/flower_shop/assets/service-1.jpg';
                        }
                        ?>
                    <img src="<?= $image_src ?>" 
                         alt="<?= htmlspecialchars($bouquet['nom']) ?>" 
                         style="width: 100%; height: 500px; object-fit: cover;">
                    
                    <!-- Badges -->
                    <?php if ($bouquet['stock'] <= 3 && $bouquet['stock'] > 0): ?>
                        <div style="position: absolute; top: 20px; right: 20px; background: #ff6b6b; color: white; padding: 8px 15px; border-radius: 25px; font-size: 12px; font-weight: 600;">Plus que <?= $bouquet['stock'] ?>!</div>
                    <?php elseif ($bouquet['stock'] == 0): ?>
                        <div style="position: absolute; top: 20px; right: 20px; background: #666; color: white; padding: 8px 15px; border-radius: 25px; font-size: 12px; font-weight: 600;">Rupture de stock</div>
                    <?php endif; ?>
                    
                    <?php if ($in_wishlist): ?>
                        <div style="position: absolute; top: 20px; left: 20px; background: #ff6b6b; color: white; padding: 8px 15px; border-radius: 25px; font-size: 12px; font-weight: 600;">❤️ Dans votre wishlist</div>
                    <?php endif; ?>
                </div>
                
                <!-- Miniatures (placeholder pour galerie) -->
                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-top: 20px;">
                    <?php for($i = 0; $i < 4; $i++): ?>
                        <div style="border-radius: 10px; overflow: hidden; cursor: pointer; opacity: 0.7; transition: opacity 0.3s ease;"
                             onmouseover="this.style.opacity='1'"
                             onmouseout="this.style.opacity='0.7'">
                            <?php 
                        $image_path = $bouquet['image'] ?: 'service-1.jpg';
                        // Check if image exists in uploads first, then fallback to assets
                        $full_upload_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/uploads/' . $image_path;
                        $full_assets_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/' . $image_path;
                        
                        if (!empty($bouquet['image']) && file_exists($full_upload_path)) {
                            $image_src = '/flower_shop/assets/uploads/' . $image_path;
                        } elseif (file_exists($full_assets_path)) {
                            $image_src = '/flower_shop/assets/' . $image_path;
                        } else {
                            // Fallback to a guaranteed default image if both fail
                            $image_src = '/flower_shop/assets/service-1.jpg';
                        }
                        ?>
                    <img src="<?= $image_src ?>" 
                                 alt="Vue <?= $i+1 ?>" 
                                 style="width: 100%; height: 80px; object-fit: cover;">
                        </div>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Informations produit -->
            <div>
                <div style="margin-bottom: 30px;">
                    <p style="color: #666; font-size: 14px; margin-bottom: 10px;"><?= htmlspecialchars($bouquet['categorie_nom'] ?? 'Toutes catégories') ?></p>
                    <h1 style="font-size: 2.5rem; margin: 0 0 20px; line-height: 1.2;"><?= htmlspecialchars($bouquet['nom']) ?></h1>
                    
                    <!-- Notes -->
                    <?php if (isset($bouquet['avg_note']) && $bouquet['avg_note'] > 0): ?>
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                            <div style="display: flex; align-items: center; gap: 5px;">
                                <span style="font-size: 1.2rem;">⭐</span>
                                <span style="font-weight: 600;"><?= number_format($bouquet['avg_note'], 1) ?></span>
                            </div>
                            <span style="color: #666;">(<?= $bouquet['review_count'] ?? 0 ?> avis)</span>
                            <a href="#reviews" style="color: #d4a373; text-decoration: none;">Voir les avis</a>
                        </div>
                    <?php endif; ?>
                    
                    <div style="display: flex; align-items: baseline; gap: 20px; margin-bottom: 30px;">
                        <span style="font-family: 'Cormorant Garamond', serif; font-size: 2.5rem; color: #d4a373; font-weight: 600;">
                            <?= format_price($bouquet['prix']) ?>
                        </span>
                        <span style="color: <?= $bouquet['stock'] > 0 ? '#2ecc71' : '#e74c3c' ?>; font-size: 14px;">
                            <?= $bouquet['stock'] > 0 ? 'En stock (' . $bouquet['stock'] . ' disponibles)' : 'Rupture de stock' ?>
                        </span>
                    </div>
                </div>

                <!-- Description -->
                <div style="margin-bottom: 40px;">
                    <h3 style="margin-bottom: 15px; font-size: 1.3rem;">Description</h3>
                    <p style="line-height: 1.8; color: #555;"><?= nl2br(htmlspecialchars($bouquet['description'])) ?></p>
                </div>

                <!-- Actions -->
                <div style="background: #fcf8f5; padding: 30px; border-radius: 20px; margin-bottom: 30px;">
                    <form action="panier-ajouter.php" method="POST" style="display: grid; gap: 20px;">
                        <input type="hidden" name="bouquet_id" value="<?= $bouquet['id'] ?>">
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div>
                                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Quantité</label>
                                <div style="display: flex; align-items: center; border: 1px solid #ddd; border-radius: 10px; overflow: hidden;">
                                    <button type="button" onclick="changeQuantity(-1)" style="background: none; border: none; padding: 12px 15px; cursor: pointer; font-size: 18px;">−</button>
                                    <input type="number" name="quantite" id="quantity" value="1" min="1" max="<?= $bouquet['stock'] ?>" style="border: none; text-align: center; width: 60px; padding: 12px 0;">
                                    <button type="button" onclick="changeQuantity(1)" style="background: none; border: none; padding: 12px 15px; cursor: pointer; font-size: 18px;">+</button>
                                </div>
                            </div>
                            
                            <div>
                                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Message personnalisé</label>
                                <input type="text" name="message" placeholder="Optionnel" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 10px;">
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 15px;">
                            <button type="submit" class="btn btn-dark" style="padding: 15px; font-size: 16px;" <?= $bouquet['stock'] == 0 ? 'disabled' : '' ?>>
                                <?= $bouquet['stock'] == 0 ? 'Indisponible' : 'Ajouter au panier' ?>
                            </button>
                            
                            <?php if (is_logged_in()): ?>
                                <button type="button" onclick="toggleWishlist(<?= $bouquet['id'] ?>)" id="wishlist-btn" 
                                        class="btn btn-light" style="padding: 15px; background: <?= $in_wishlist ? '#ff6b6b' : '#fff' ?>; color: <?= $in_wishlist ? 'white' : '#333' ?>;">
                                    <?= $in_wishlist ? '💔 Retirer' : '❤️ Wishlist' ?>
                                </button>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-light" style="display: block; text-align: center; padding: 15px; text-decoration: none;">❤️ Wishlist</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- Livraison -->
                <div style="border-top: 1px solid #eee; padding-top: 30px;">
                    <h3 style="margin-bottom: 20px; font-size: 1.3rem;">Livraison</h3>
                    <div style="display: grid; gap: 15px;">
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <span style="font-size: 1.5rem;">🚚</span>
                            <div>
                                <strong>Livraison Standard</strong>
                                <p style="margin: 5px 0; color: #666; font-size: 14px;">24-48h - 5,99€</p>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <span style="font-size: 1.5rem;">⚡</span>
                            <div>
                                <strong>Livraison Express</strong>
                                <p style="margin: 5px 0; color: #666; font-size: 14px;">Même jour - 12,99€</p>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <span style="font-size: 1.5rem;">🏪</span>
                            <div>
                                <strong>Click & Collect</strong>
                                <p style="margin: 5px 0; color: #666; font-size: 14px;">Retrait boutique - Gratuit</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reviews -->
        <div id="reviews" style="margin-bottom: 80px;">
            <div style="text-align: center; margin-bottom: 50px;">
                <h2 style="margin-bottom: 20px; font-size: 2rem;">Avis des clients</h2>
                <?php if (isset($bouquet['avg_note']) && $bouquet['avg_note'] > 0): ?>
                    <div style="display: flex; justify-content: center; align-items: center; gap: 20px; margin-bottom: 30px;">
                        <div style="text-align: center;">
                            <div style="font-size: 3rem; font-weight: 700; color: #d4a373;"><?= number_format($bouquet['avg_note'], 1) ?></div>
                            <div style="color: #666;">/ 5</div>
                        </div>
                        <div>
                            <div style="font-size: 1.5rem; margin-bottom: 5px;">⭐⭐⭐⭐⭐</div>
                            <div style="color: #666;"><?= $bouquet['review_count'] ?> avis</div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if (is_logged_in()): ?>
                    <button onclick="showReviewForm()" class="btn btn-dark">Donner mon avis</button>
                <?php else: ?>
                    <a href="login.php" class="btn btn-dark">Connectez-vous pour donner votre avis</a>
                <?php endif; ?>
            </div>

            <!-- Formulaire review (caché par défaut) -->
            <div id="review-form" style="display: none; background: #fcf8f5; padding: 30px; border-radius: 20px; margin-bottom: 40px;">
                <h3 style="margin-bottom: 20px;">Donner votre avis</h3>
                <form id="add-review-form" style="display: grid; gap: 20px;">
                    <input type="hidden" name="bouquet_id" value="<?= $bouquet_id ?>">
                    
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Note</label>
                        <div class="rating-stars" style="display: flex; gap: 10px; font-size: 2rem;">
                            <span class="star" data-rating="1" style="cursor: pointer;">⭐</span>
                            <span class="star" data-rating="2" style="cursor: pointer;">⭐</span>
                            <span class="star" data-rating="3" style="cursor: pointer;">⭐</span>
                            <span class="star" data-rating="4" style="cursor: pointer;">⭐</span>
                            <span class="star" data-rating="5" style="cursor: pointer;">⭐</span>
                        </div>
                        <input type="hidden" name="note" id="review-note" value="5">
                    </div>
                    
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Titre</label>
                        <input type="text" name="titre" maxlength="200" required style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 10px;">
                    </div>
                    
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Commentaire</label>
                        <textarea name="commentaire" rows="4" required style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 10px;"></textarea>
                    </div>
                    
                    <div style="display: flex; gap: 15px;">
                        <button type="submit" class="btn btn-dark">Envoyer mon avis</button>
                        <button type="button" onclick="hideReviewForm()" class="btn btn-light">Annuler</button>
                    </div>
                </form>
            </div>

            <!-- Liste des reviews -->
            <div class="reviews-list" style="display: grid; gap: 30px;">
                <?php if (empty($reviews)): ?>
                    <div style="text-align: center; padding: 40px; color: #666;">
                        <p>Soyez le premier à donner votre avis sur ce bouquet !</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($reviews as $review): ?>
                        <div style="background: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.05);">
                            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px;">
                                <div>
                                    <div style="font-weight: 600; margin-bottom: 5px;"><?= htmlspecialchars($review['prenom'] . ' ' . $review['nom']) ?></div>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div style="color: #d4a373;">
                                            <?php for($i = 0; $i < $review['note']; $i++): ?>⭐<?php endfor; ?>
                                        </div>
                                        <span style="color: #666; font-size: 14px;"><?= $review['date_formatee'] ?></span>
                                    </div>
                                </div>
                                <?php if ($review['titre']): ?>
                                    <h4 style="margin: 0; color: #333;"><?= htmlspecialchars($review['titre']) ?></h4>
                                <?php endif; ?>
                            </div>
                            <?php if ($review['commentaire']): ?>
                                <p style="line-height: 1.6; color: #555; margin: 0;"><?= nl2br(htmlspecialchars($review['commentaire'])) ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Produits similaires -->
        <?php if (!empty($similaires)): ?>
            <div>
                <h2 style="text-align: center; margin-bottom: 50px; font-size: 2rem;">Vous aimerez aussi</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px;">
                    <?php foreach ($similaires as $similaire): ?>
                        <article class="similar-product" style="background: #fff; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                            <div style="height: 200px; overflow: hidden;">
                                <?php 
                                $sim_image_path = $similaire['image'] ?: 'service-1.jpg';
                                $sim_full_upload_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/uploads/' . $sim_image_path;
                                $sim_full_assets_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/' . $sim_image_path;
                                
                                if (!empty($similaire['image']) && file_exists($sim_full_upload_path)) {
                                    $sim_image_src = '/flower_shop/assets/uploads/' . $sim_image_path;
                                } elseif (file_exists($sim_full_assets_path)) {
                                    $sim_image_src = '/flower_shop/assets/' . $sim_image_path;
                                } else {
                                    $sim_image_src = '/flower_shop/assets/service-1.jpg';
                                }
                                ?>
                                <img src="<?= $sim_image_src ?>" 
                                     alt="<?= htmlspecialchars($similaire['nom']) ?>" 
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <div style="padding: 20px;">
                                <h3 style="margin: 0 0 10px; font-size: 1.1rem;"><?= htmlspecialchars($similaire['nom']) ?></h3>
                                <p style="color: #666; font-size: 0.9rem; margin: 0 0 15px;"><?= htmlspecialchars($similaire['categorie_nom'] ?? 'Toutes catégories') ?></p>
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; color: #d4a373; font-weight: 600;">
                                        <?= format_price($similaire['prix']) ?>
                                    </span>
                                    <a href="bouquet-detail.php?id=<?= $similaire['id'] ?>" class="btn btn-dark" style="padding: 8px 20px; font-size: 14px;">Voir</a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
function changeQuantity(delta) {
    const input = document.getElementById('quantity');
    const newValue = parseInt(input.value) + delta;
    const max = parseInt(input.max);
    
    if (newValue >= 1 && newValue <= max) {
        input.value = newValue;
    }
}

function toggleWishlist(bouquetId) {
    fetch('wishlist-toggle.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({bouquet_id: bouquetId})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const btn = document.getElementById('wishlist-btn');
            if (data.in_wishlist) {
                btn.style.background = '#ff6b6b';
                btn.style.color = 'white';
                btn.innerHTML = '💔 Retirer';
            } else {
                btn.style.background = '#fff';
                btn.style.color = '#333';
                btn.innerHTML = '❤️ Wishlist';
            }
        }
    });
}

function showReviewForm() {
    document.getElementById('review-form').style.display = 'block';
    document.getElementById('review-form').scrollIntoView({behavior: 'smooth'});
}

function hideReviewForm() {
    document.getElementById('review-form').style.display = 'none';
}

// Rating stars
document.querySelectorAll('.star').forEach(star => {
    star.addEventListener('click', function() {
        const rating = this.dataset.rating;
        document.getElementById('review-note').value = rating;
        
        // Update visual
        document.querySelectorAll('.star').forEach((s, index) => {
            s.style.opacity = index < rating ? '1' : '0.3';
        });
    });
    
    star.addEventListener('mouseover', function() {
        const rating = this.dataset.rating;
        document.querySelectorAll('.star').forEach((s, index) => {
            s.style.opacity = index < rating ? '1' : '0.3';
        });
    });
});

document.querySelector('.rating-stars').addEventListener('mouseleave', function() {
    const currentRating = document.getElementById('review-note').value;
    document.querySelectorAll('.star').forEach((s, index) => {
        s.style.opacity = index < currentRating ? '1' : '0.3';
    });
});

// Submit review
document.getElementById('add-review-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData);
    
    fetch('review-add.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            hideReviewForm();
            location.reload();
        } else {
            alert(result.message || 'Erreur lors de l\'envoi de l\'avis');
        }
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
