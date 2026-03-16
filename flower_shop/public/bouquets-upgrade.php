<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Récupération des filtres
$categorie_id = isset($_GET['categorie']) ? (int)$_GET['categorie'] : 0;
$prix_min = isset($_GET['prix_min']) ? (float)$_GET['prix_min'] : 0;
$prix_max = isset($_GET['prix_max']) ? (float)$_GET['prix_max'] : 999;
$en_stock = isset($_GET['en_stock']) ? 1 : 0;
$tri = isset($_GET['tri']) ? $_GET['tri'] : 'date';
$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';

// Construction de la requête
$where_conditions = ["b.actif = 1"];
$params = [];
$types = "";

if ($categorie_id > 0) {
    $where_conditions[] = "b.categorie_id = ?";
    $params[] = $categorie_id;
    $types .= "i";
}

if ($prix_min > 0) {
    $where_conditions[] = "b.prix >= ?";
    $params[] = $prix_min;
    $types .= "d";
}

if ($prix_max < 999) {
    $where_conditions[] = "b.prix <= ?";
    $params[] = $prix_max;
    $types .= "d";
}

if ($en_stock) {
    $where_conditions[] = "b.stock > 0";
}

if (!empty($search)) {
    $where_conditions[] = "(b.nom LIKE ? OR b.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= "ss";
}

// Tri
$order_options = [
    'recent' => 'b.date_creation DESC',
    'prix_croissant' => 'b.prix ASC',
    'prix_decroissant' => 'b.prix DESC',
    'nom' => 'b.nom ASC',
    'date' => 'b.date_creation DESC'
];

$order_clause = $order_options[$tri] ?? $order_options['date'];

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

$query = "
    SELECT b.*
    FROM bouquets b
    $where_clause
    ORDER BY $order_clause
";

$stmt = $mysqli->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$bouquets = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Categories table doesn't exist in current database, skipping categories query
$categories = [];

// Prix min/max pour filtres
$prix_range = $mysqli->query("SELECT MIN(prix) as min_prix, MAX(prix) as max_prix FROM bouquets WHERE actif = 1")->fetch_assoc();

require_once __DIR__ . '/includes/header.php';
?>

<main style="padding-top: 120px;">
    <section class="services" style="padding: 60px 20px;">
        <div class="section-heading centered">
            <p class="eyebrow reveal-up">notre collection</p>
            <h2 class="section-title reveal-up">Découvrez nos bouquets d'exception</h2>
            <p class="section-text reveal-up" style="max-width: 600px; margin: 0 auto;">
                Des compositions artisanales créées avec passion pour illuminer vos moments précieux.
            </p>
        </div>

        <!-- Barre de recherche et filtres -->
        <div class="filters-section" style="max-width: 1200px; margin: 60px auto 40px;">
            <form method="GET" class="search-filters" style="background: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr auto; gap: 20px; align-items: end;">
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Recherche</label>
                        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Rechercher un bouquet..." style="width: 100%; padding: 12px 15px; border: 1px solid #e0e0e0; border-radius: 10px; font-size: 14px;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Catégorie</label>
                        <select name="categorie" style="width: 100%; padding: 12px 15px; border: 1px solid #e0e0e0; border-radius: 10px; font-size: 14px;">
                            <option value="0">Toutes les catégories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $categorie_id == $cat['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Prix</label>
                        <select name="tri" style="width: 100%; padding: 12px 15px; border: 1px solid #e0e0e0; border-radius: 10px; font-size: 14px;">
                            <option value="date" <?= $tri == 'date' ? 'selected' : '' ?>>Nouveautés</option>
                            <option value="prix_croissant" <?= $tri == 'prix_croissant' ? 'selected' : '' ?>>Prix croissant</option>
                            <option value="prix_decroissant" <?= $tri == 'prix_decroissant' ? 'selected' : '' ?>>Prix décroissant</option>
                            <option value="note" <?= $tri == 'note' ? 'selected' : '' ?>>Mieux notés</option>
                            <option value="populaire" <?= $tri == 'populaire' ? 'selected' : '' ?>>Plus populaires</option>
                        </select>
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Disponibilité</label>
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" name="en_stock" value="1" <?= $en_stock ? 'checked' : '' ?> style="margin-right: 8px;">
                            <span style="font-size: 14px;">En stock uniquement</span>
                        </label>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-dark" style="padding: 12px 30px;">Filtrer</button>
                    </div>
                </div>
                
                <!-- Filtres de prix avancés -->
                <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #f0f0f0;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr 200px; gap: 20px; align-items: end;">
                        <div>
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Prix min</label>
                            <input type="number" name="prix_min" value="<?= $prix_min ?>" min="0" step="0.01" placeholder="0€" style="width: 100%; padding: 10px 15px; border: 1px solid #e0e0e0; border-radius: 10px; font-size: 14px;">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Prix max</label>
                            <input type="number" name="prix_max" value="<?= $prix_max < 999 ? $prix_max : '' ?>" min="0" step="0.01" placeholder="<?= number_format($prix_range['max_prix'], 2) ?>€" style="width: 100%; padding: 10px 15px; border: 1px solid #e0e0e0; border-radius: 10px; font-size: 14px;">
                        </div>
                        <div>
                            <a href="bouquets.php" class="btn btn-light" style="display: block; text-align: center; padding: 10px;">Réinitialiser</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Résultats -->
        <div style="max-width: 1200px; margin: 0 auto;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <p style="color: #666; font-size: 14px;">
                    <?= count($bouquets) ?> bouquet(s) trouvé(s)
                    <?php if (!empty($search)): ?>pour "<?= htmlspecialchars($search) ?>"<?php endif; ?>
                </p>
                <div style="display: flex; gap: 10px;">
                    <button onclick="changeView('grid')" id="grid-view-btn" class="view-btn active" style="background: #1a1a1a; color: white; border: none; padding: 8px 12px; border-radius: 5px; cursor: pointer;">Grille</button>
                    <button onclick="changeView('list')" id="list-view-btn" class="view-btn" style="background: #f0f0f0; color: #666; border: none; padding: 8px 12px; border-radius: 5px; cursor: pointer;">Liste</button>
                </div>
            </div>

            <?php if (empty($bouquets)): ?>
                <div style="text-align: center; padding: 80px 20px; background: #fff; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                    <div style="font-size: 4rem; margin-bottom: 20px;">🌸</div>
                    <h3 style="margin-bottom: 15px; color: #333;">Aucun bouquet trouvé</h3>
                    <p style="color: #666; margin-bottom: 30px;">Essayez de modifier vos filtres ou découvrez toute notre collection.</p>
                    <a href="bouquets.php" class="btn btn-dark">Voir tous les bouquets</a>
                </div>
            <?php else: ?>
                <div id="products-grid" class="products-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px;">
                    <?php foreach ($bouquets as $bouquet): ?>
                        <article class="product-card reveal-card" style="background: #fff; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: all 0.3s ease; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                            <!-- Badge de stock -->
                            <?php if ($bouquet['stock'] <= 3 && $bouquet['stock'] > 0): ?>
                                <div style="position: absolute; top: 15px; right: 15px; background: #ff6b6b; color: white; padding: 5px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; z-index: 10;">Plus que <?= $bouquet['stock'] ?>!</div>
                            <?php elseif ($bouquet['stock'] == 0): ?>
                                <div style="position: absolute; top: 15px; right: 15px; background: #666; color: white; padding: 5px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; z-index: 10;">Rupture</div>
                            <?php endif; ?>

                            <!-- Badge de note -->
                            <?php if (isset($bouquet['avg_note']) && $bouquet['avg_note'] > 0): ?>
                                <div style="position: absolute; top: 15px; left: 15px; background: #fff; padding: 5px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; z-index: 10; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                    ⭐ <?= number_format($bouquet['avg_note'], 1) ?> (<?= $bouquet['review_count'] ?? 0 ?>)
                                </div>
                            <?php endif; ?>

                            <div style="position: relative; height: 280px; overflow: hidden;">
                                <?php 
                                $image_path = $bouquet['image'] ?: 'service-1.jpg';
                                $full_upload_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/uploads/' . $image_path;
                                $full_assets_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/' . $image_path;
                                
                                if (!empty($bouquet['image']) && file_exists($full_upload_path)) {
                                    $image_src = '/flower_shop/assets/uploads/' . $image_path;
                                } elseif (file_exists($full_assets_path)) {
                                    $image_src = '/flower_shop/assets/' . $image_path;
                                } else {
                                    $image_src = '/flower_shop/assets/service-1.jpg';
                                }
                                ?>
                                <img src="<?= $image_src ?>" 
                                     alt="<?= htmlspecialchars($bouquet['nom']) ?>" 
                                     style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;"
                                     onmouseover="this.style.transform='scale(1.1)'"
                                     onmouseout="this.style.transform='scale(1)'">
                                
                                <!-- Actions rapides -->
                                <div class="quick-actions" style="position: absolute; top: 15px; right: 50px; display: flex; flex-direction: column; gap: 10px; opacity: 0; transition: opacity 0.3s ease;">
                                    <button onclick="toggleWishlist(<?= $bouquet['id'] ?>, this)" class="wishlist-btn" style="background: rgba(255,255,255,0.9); border: none; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease;">
                                        <span style="font-size: 18px;">❤️</span>
                                    </button>
                                    <button onclick="quickView(<?= $bouquet['id'] ?>)" style="background: rgba(255,255,255,0.9); border: none; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                                        <span style="font-size: 18px;">👁️</span>
                                    </button>
                                </div>
                            </div>

                            <div style="padding: 25px;">
                                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
                                    <div style="flex: 1;">
                                        <h3 style="margin: 0 0 8px; font-size: 1.2rem; line-height: 1.3;"><?= htmlspecialchars($bouquet['nom']) ?></h3>
                                        <p style="color: #666; font-size: 0.9rem; margin: 0;"><?= htmlspecialchars($bouquet['categorie_nom'] ?? 'Toutes catégories') ?></p>
                                    </div>
                                    <div style="text-align: right;">
                                        <span style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; color: #d4a373; font-weight: 600; display: block;">
                                            <?= format_price($bouquet['prix']) ?>
                                        </span>
                                        <?php if (isset($bouquet['avg_note']) && $bouquet['avg_note'] > 0): ?>
                                            <div style="font-size: 0.8rem; color: #666; margin-top: 3px;">
                                                ⭐ <?= number_format($bouquet['avg_note'], 1) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <p style="color: #666; margin-bottom: 20px; line-height: 1.5; font-size: 0.9rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                    <?= htmlspecialchars($bouquet['description']) ?>
                                </p>

                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                    <a href="bouquet-detail.php?id=<?= $bouquet['id'] ?>" class="btn btn-light" style="text-align: center; padding: 12px;">Voir détails</a>
                                    <form action="panier-ajouter.php" method="POST" style="margin: 0;">
                                        <input type="hidden" name="bouquet_id" value="<?= $bouquet['id'] ?>">
                                        <button type="submit" class="btn btn-dark" style="width: 100%; padding: 12px;" <?= $bouquet['stock'] == 0 ? 'disabled' : '' ?>>
                                            <?= $bouquet['stock'] == 0 ? 'Indisponible' : 'Ajouter' ?>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>

                        <script>
                            document.querySelector('.product-card').addEventListener('mouseenter', function() {
                                this.querySelector('.quick-actions').style.opacity = '1';
                            });
                            document.querySelector('.product-card').addEventListener('mouseleave', function() {
                                this.querySelector('.quick-actions').style.opacity = '0';
                            });
                        </script>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<script>
function changeView(view) {
    const grid = document.getElementById('products-grid');
    const gridBtn = document.getElementById('grid-view-btn');
    const listBtn = document.getElementById('list-view-btn');
    
    if (view === 'list') {
        grid.style.gridTemplateColumns = '1fr';
        listBtn.style.background = '#1a1a1a';
        listBtn.style.color = 'white';
        gridBtn.style.background = '#f0f0f0';
        gridBtn.style.color = '#666';
    } else {
        grid.style.gridTemplateColumns = 'repeat(auto-fit, minmax(320px, 1fr))';
        gridBtn.style.background = '#1a1a1a';
        gridBtn.style.color = 'white';
        listBtn.style.background = '#f0f0f0';
        listBtn.style.color = '#666';
    }
}

function toggleWishlist(bouquetId, button) {
    fetch('wishlist-toggle.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({bouquet_id: bouquetId})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            button.style.background = data.in_wishlist ? '#ff6b6b' : 'rgba(255,255,255,0.9)';
            button.querySelector('span').textContent = data.in_wishlist ? '💔' : '❤️';
        }
    });
}

function quickView(bouquetId) {
    // Implémenter modal quick view
    console.log('Quick view:', bouquetId);
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
