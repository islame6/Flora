<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$panier = isset($_SESSION['panier']) ? $_SESSION['panier'] : [];
$total = 0;
$nombre_articles = 0;

foreach ($panier as $item) {
    $total += $item['prix'] * $item['quantite'];
    $nombre_articles += $item['quantite'];
}

// Récupérer les options de livraison (table n'existe pas, options fixes)
$livraison_options = [
    ['id' => 1, 'nom' => 'Livraison Standard', 'prix' => 5.00, 'delai' => '2-3 jours', 'description' => 'Livraison standard en 2-3 jours ouvrés'],
    ['id' => 2, 'nom' => 'Livraison Express', 'prix' => 10.00, 'delai' => '24h', 'description' => 'Livraison rapide le lendemain avant 12h']
];

$errors = [];
$success_message = '';

if (isset($_GET['success'])) {
    $success_message = "Article ajouté au panier !";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_quantite') {
    $bouquet_id = (int)$_POST['bouquet_id'];
    $quantite = (int)$_POST['quantite'];
    
    if (isset($_SESSION['panier'][$bouquet_id]) && $quantite > 0) {
        $_SESSION['panier'][$bouquet_id]['quantite'] = $quantite;
        header('Content-Type: application/json');
        echo json_encode(['success' => true]);
        exit();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'supprimer') {
    $id_a_supprimer = (int)$_POST['bouquet_id'];
    if (isset($_SESSION['panier'][$id_a_supprimer])) {
        unset($_SESSION['panier'][$id_a_supprimer]);
        redirect('panier-upgrade.php', "Article supprimé du panier.", "success");
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- Floating Cart Summary -->
<div id="floating-cart" class="floating-cart" style="position: fixed; top: 100px; right: 20px; background: #fff; padding: 20px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); z-index: 1000; max-width: 300px; transition: all 0.3s ease; transform: translateX(320px);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h4 style="margin: 0; font-size: 1.1rem;">Mon Panier</h4>
        <button onclick="toggleFloatingCart()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer;">×</button>
    </div>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <span style="color: #666; font-size: 0.9rem;"><?= $nombre_articles ?> article(s)</span>
        <span style="font-weight: 600; color: #d4a373;"><?= format_price($total) ?></span>
    </div>
    <a href="panier-upgrade.php" class="btn btn-dark" style="display: block; text-align: center; text-decoration: none;">Voir le panier</a>
</div>

<!-- Cart Toggle Button -->
<button id="cart-toggle" onclick="toggleFloatingCart()" style="position: fixed; top: 100px; right: 20px; background: #1a1a1a; color: white; border: none; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; z-index: 999; box-shadow: 0 5px 20px rgba(0,0,0,0.2); font-size: 1.5rem;">
    🛒
    <?php if ($nombre_articles > 0): ?>
        <span style="position: absolute; top: -5px; right: -5px; background: #ff6b6b; color: white; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: 600;"><?= $nombre_articles ?></span>
    <?php endif; ?>
</button>

<main style="padding: 150px 20px 100px; min-height: 80vh;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 50px;">
            <div>
                <p class="eyebrow">votre sélection</p>
                <h2 class="section-title">Mon Panier</h2>
            </div>
            <a href="bouquets-upgrade.php" class="text-link">Continuer mes achats</a>
        </div>

        <?php if ($success_message): ?>
            <div style="background: #d4edda; color: #155724; padding: 15px 25px; border-radius: 10px; margin-bottom: 20px; text-align: center;">
                <?= $success_message ?>
            </div>
        <?php endif; ?>

        <?php if (empty($panier)): ?>
            <div style="text-align: center; padding: 80px 20px; background: #fff; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <div style="font-size: 4rem; margin-bottom: 20px;">🛒</div>
                <h3 style="margin-bottom: 15px; color: #333;">Votre panier est vide</h3>
                <p style="color: #666; margin-bottom: 30px;">Découvrez nos magnifiques bouquets et remplissez votre panier !</p>
                <a href="bouquets-upgrade.php" class="btn btn-dark">Découvrir nos bouquets</a>
            </div>
        <?php else: ?>
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
                <!-- Articles du panier -->
                <div style="background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 1px solid #eee; text-align: left;">
                                <th style="padding: 15px 0; font-weight: 600;">Produit</th>
                                <th style="padding: 15px 0; font-weight: 600;">Prix</th>
                                <th style="padding: 15px 0; font-weight: 600;">Quantité</th>
                                <th style="padding: 15px 0; font-weight: 600;">Total</th>
                                <th style="padding: 15px 0; font-weight: 600;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($panier as $id => $item): 
                                $sous_total = $item['prix'] * $item['quantite'];
                            ?>
                                <tr style="border-bottom: 1px solid #eee;" id="cart-item-<?= $id ?>">
                                    <td style="padding: 20px 0;">
                                        <div style="display: flex; align-items: center; gap: 15px;">
                                            <?php 
                                            $image_path = $item['image'] ?: 'service-1.jpg';
                                            $full_upload_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/uploads/' . $image_path;
                                            $full_assets_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/' . $image_path;
                                            
                                            if (file_exists($full_upload_path) && !empty($item['image'])) {
                                                $image_src = '/flower_shop/assets/uploads/' . $image_path;
                                            } elseif (file_exists($full_assets_path)) {
                                                $image_src = '/flower_shop/assets/' . $image_path;
                                            } else {
                                                $image_src = '/flower_shop/assets/service-1.jpg';
                                            }
                                            ?>
                                            <img src="<?= $image_src ?>" alt="<?= htmlspecialchars($item['nom']) ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 10px;">
                                            <div>
                                                <h4 style="margin: 0 0 5px; font-weight: 600;"><?= htmlspecialchars($item['nom']) ?></h4>
                                                <p style="margin: 0; color: #666; font-size: 0.9rem;">Bouquet floral</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="padding: 20px 0;"><?= format_price($item['prix']) ?></td>
                                    <td style="padding: 20px 0;">
                                        <div style="display: flex; align-items: center; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; width: fit-content;">
                                            <button onclick="updateQuantity(<?= $id ?>, -1)" style="background: none; border: none; padding: 5px 10px; cursor: pointer;">−</button>
                                            <input type="number" id="qty-<?= $id ?>" value="<?= $item['quantite'] ?>" min="1" style="border: none; text-align: center; width: 50px; padding: 5px;" onchange="updateQuantityFromInput(<?= $id ?>)">
                                            <button onclick="updateQuantity(<?= $id ?>, 1)" style="background: none; border: none; padding: 5px 10px; cursor: pointer;">+</button>
                                        </div>
                                    </td>
                                    <td style="padding: 20px 0; font-weight: 600; color: #d4a373;" class="item-total-<?= $id ?>"><?= format_price($sous_total) ?></td>
                                    <td style="padding: 20px 0;">
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="action" value="supprimer">
                                            <input type="hidden" name="bouquet_id" value="<?= $id ?>">
                                            <button type="submit" style="background: none; border: none; color: #e74c3c; cursor: pointer; font-size: 1.2rem;">🗑️</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Récapitulatif et validation -->
                <div>
                    <!-- Code promo -->
                    <div style="background: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 20px;">
                        <h4 style="margin-bottom: 20px;">Code promo</h4>
                        <div style="display: flex; gap: 10px;">
                            <input type="text" id="promo-code" placeholder="Entrez votre code" style="flex: 1; padding: 12px 15px; border: 1px solid #ddd; border-radius: 10px;">
                            <button onclick="applyPromo()" class="btn btn-dark">Appliquer</button>
                        </div>
                        <div id="promo-result" style="margin-top: 10px; font-size: 0.9rem;"></div>
                    </div>

                    <!-- Options de livraison -->
                    <div style="background: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 20px;">
                        <h4 style="margin-bottom: 20px;">Livraison</h4>
                        <div style="display: grid; gap: 15px;">
                            <?php foreach ($livraison_options as $option): ?>
                                <label style="display: flex; align-items: center; gap: 15px; cursor: pointer; padding: 15px; border: 2px solid #f0f0f0; border-radius: 10px; transition: all 0.3s ease;" onmouseover="this.style.borderColor='#d4a373'" onmouseout="this.style.borderColor='#f0f0f0'">
                                    <input type="radio" name="livraison" value="<?= $option['id'] ?>" data-prix="<?= $option['prix'] ?>" onchange="updateLivraison(this)" <?= $option['id'] == 1 ? 'checked' : '' ?>>
                                    <div style="display: flex; align-items: center; gap: 20px;">
                                    <div style="width: 100px; height: 100px; overflow: hidden; border-radius: 15px;">
                                        <?php 
                                        $image_path = $item['image'] ?: 'service-1.jpg';
                                        $full_upload_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/uploads/' . $image_path;
                                        $full_assets_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/' . $image_path;
                                        
                                        if (file_exists($full_upload_path) && !empty($item['image'])) {
                                            $image_src = '/flower_shop/assets/uploads/' . $image_path;
                                        } elseif (file_exists($full_assets_path)) {
                                            $image_src = '/flower_shop/assets/' . $image_path;
                                        } else {
                                            $image_src = '/flower_shop/assets/service-1.jpg';
                                        }
                                        ?>
                                        <img src="<?= $image_src ?>" alt="<?= htmlspecialchars($item['nom']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                    <div style="font-weight: 600; color: #d4a373;"><?= format_price($option['prix']) ?></div>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Récapitulatif -->
                    <div style="background: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                        <h4 style="margin-bottom: 25px;">Récapitulatif</h4>
                        <div style="display: grid; gap: 15px; margin-bottom: 25px;">
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: #666;">Sous-total</span>
                                <span id="sous-total"><?= format_price($total) ?></span>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: #666;">Livraison</span>
                                <span id="livraison-prix"><?= format_price($livraison_options[0]['prix']) ?></span>
                            </div>
                            <div id="promo-discount" style="display: none; justify-content: space-between; color: #27ae60;">
                                <span>Réduction promo</span>
                                <span id="promo-montant">-0,00 €</span>
                            </div>
                            <div style="border-top: 1px solid #eee; padding-top: 20px; display: flex; justify-content: space-between; font-size: 1.2rem; font-weight: 700;">
                                <span>Total</span>
                                <span id="total-final" style="color: #d4a373;"><?= format_price($total + $livraison_options[0]['prix']) ?></span>
                            </div>
                        </div>
                        
                        <?php if (is_logged_in()): ?>
                            <a href="commande-valider-upgrade.php" class="btn btn-dark full" style="display: block; text-align: center; text-decoration: none; padding: 15px;">
                                Valider ma commande (<?= format_price($total + $livraison_options[0]['prix']) ?>)
                            </a>
                        <?php else: ?>
                            <div>
                                <p style="text-align: center; margin-bottom: 15px; color: #666;">Connectez-vous pour commander</p>
                                <a href="login.php" class="btn btn-dark full" style="display: block; text-align: center; text-decoration: none; padding: 15px;">Se connecter</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
let floatingCartVisible = false;
let livraisonPrix = <?= $livraison_options[0]['prix'] ?>;
let promoReduction = 0;

function toggleFloatingCart() {
    const cart = document.getElementById('floating-cart');
    floatingCartVisible = !floatingCartVisible;
    
    if (floatingCartVisible) {
        cart.style.transform = 'translateX(0)';
    } else {
        cart.style.transform = 'translateX(320px)';
    }
}

function updateQuantity(bouquetId, delta) {
    const input = document.getElementById('qty-' + bouquetId);
    const newValue = parseInt(input.value) + delta;
    
    if (newValue >= 1) {
        input.value = newValue;
        updateQuantityAjax(bouquetId, newValue);
    }
}

function updateQuantityFromInput(bouquetId) {
    const input = document.getElementById('qty-' + bouquetId);
    const newValue = parseInt(input.value);
    
    if (newValue >= 1) {
        updateQuantityAjax(bouquetId, newValue);
    }
}

function updateQuantityAjax(bouquetId, quantite) {
    fetch('panier-upgrade.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=update_quantite&bouquet_id=${bouquetId}&quantite=${quantite}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Mettre à jour le panier session
            location.reload(); // Simple reload pour l'instant
        }
    });
}

function updateLivraison(radio) {
    livraisonPrix = parseFloat(radio.dataset.prix);
    updateTotals();
}

function applyPromo() {
    const code = document.getElementById('promo-code').value.trim();
    const resultDiv = document.getElementById('promo-result');
    
    if (!code) {
        resultDiv.innerHTML = '<span style="color: #e74c3c;">Veuillez entrer un code</span>';
        return;
    }
    
    // Simulation de validation promo (à implémenter avec DB)
    if (code.toUpperCase() === 'FLORA10') {
        promoReduction = Math.min(10, <?= $total ?> * 0.1); // 10€ max ou 10%
        resultDiv.innerHTML = '<span style="color: #27ae60;">Code appliqué ! -10€</span>';
        document.getElementById('promo-discount').style.display = 'flex';
    } else if (code.toUpperCase() === 'BIENVENUE') {
        promoReduction = <?= $total ?> * 0.15; // 15%
        resultDiv.innerHTML = '<span style="color: #27ae60;">Code appliqué ! -15%</span>';
        document.getElementById('promo-discount').style.display = 'flex';
    } else {
        promoReduction = 0;
        resultDiv.innerHTML = '<span style="color: #e74c3c;">Code invalide</span>';
        document.getElementById('promo-discount').style.display = 'none';
    }
    
    updateTotals();
}

function updateTotals() {
    const sousTotal = <?= $total ?>;
    const total = sousTotal + livraisonPrix - promoReduction;
    
    document.getElementById('sous-total').textContent = formatPrice(sousTotal);
    document.getElementById('livraison-prix').textContent = formatPrice(livraisonPrix);
    document.getElementById('promo-montant').textContent = '-' + formatPrice(promoReduction);
    document.getElementById('total-final').textContent = formatPrice(total);
    
    // Mettre à jour les boutons de validation
    const buttons = document.querySelectorAll('a[href="commande-valider-upgrade.php"]');
    buttons.forEach(btn => {
        btn.textContent = `Valider ma commande (${formatPrice(total)})`;
    });
}

function formatPrice(prix) {
    return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' }).format(prix);
}

// Afficher le panier flottant au scroll
window.addEventListener('scroll', function() {
    const cartToggle = document.getElementById('cart-toggle');
    if (window.scrollY > 300 && <?= $nombre_articles ?> > 0) {
        cartToggle.style.display = 'flex';
    } else {
        cartToggle.style.display = 'none';
    }
});

// Cacher le panier flottant au clic extérieur
document.addEventListener('click', function(e) {
    const cart = document.getElementById('floating-cart');
    const toggle = document.getElementById('cart-toggle');
    
    if (!cart.contains(e.target) && !toggle.contains(e.target) && floatingCartVisible) {
        toggleFloatingCart();
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
