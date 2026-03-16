<?php
require_once __DIR__ . '/includes/header.php';

$panier = isset($_SESSION['panier']) ? $_SESSION['panier'] : [];
$total = 0;

if (isset($_GET['action']) && $_GET['action'] === 'supprimer' && isset($_GET['id'])) {
    $id_a_supprimer = (int)$_GET['id'];
    echo "<!-- Debug: Tentative de supprimer l'ID: " . $id_a_supprimer . " -->";
    echo "<!-- Debug: Panier avant suppression: " . print_r($_SESSION['panier'], true) . " -->";
    
    if (isset($_SESSION['panier'][$id_a_supprimer])) {
        unset($_SESSION['panier'][$id_a_supprimer]);
        echo "<!-- Debug: Panier après suppression: " . print_r($_SESSION['panier'], true) . " -->";
        redirect('panier.php', "Article supprimé du panier.", "success");
    } else {
        echo "<!-- Debug: Article ID $id_a_supprimer non trouvé dans le panier -->";
    }
}
?>

<main style="padding: 150px 20px 100px; min-height: 80vh;">
    <div style="max-width: 1000px; margin: 0 auto;">
        <p class="eyebrow" style="text-align: center !important;">votre sélection</p>
        <h2 class="section-title" style="text-align: center !important; margin-bottom: 50px; display: block; margin-left: auto; margin-right: auto; max-width: 100% !important; width: 100%;">Mon Panier</h2>

        <?php if (empty($panier)): ?>
            <div style="text-align: center; padding: 80px 40px; background: #fff; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <div style="font-size: 4rem; margin-bottom: 20px;">🛒</div>
                <h3 style="margin-bottom: 15px; color: #333; font-size: 1.5rem;">Votre panier est vide</h3>
                <p style="color: #666; margin-bottom: 30px; font-size: 1.1rem;">Découvrez nos magnifiques bouquets et remplissez votre panier !</p>
                <a href="bouquets-upgrade.php" class="btn btn-dark" style="display: inline-block; padding: 12px 30px; text-decoration: none;">Découvrir nos bouquets</a>
            </div>
        <?php else: ?>
            <div style="background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 1px solid #eee; text-align: left;">
                            <th style="padding: 15px 0; font-family: 'Inter', sans-serif; font-weight: 600;">Produit</th>
                            <th style="padding: 15px 0; font-family: 'Inter', sans-serif; font-weight: 600;">Prix</th>
                            <th style="padding: 15px 0; font-family: 'Inter', sans-serif; font-weight: 600;">Quantité</th>
                            <th style="padding: 15px 0; font-family: 'Inter', sans-serif; font-weight: 600;">Total</th>
                            <th style="padding: 15px 0; font-family: 'Inter', sans-serif; font-weight: 600;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($panier as $id => $item): 
                            $sous_total = $item['prix'] * $item['quantite'];
                            $total += $sous_total;
                        ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 20px 0; font-weight: 500; text-align: left; vertical-align: middle;">
                                    <div style="display: flex; align-items: center; gap: 15px;">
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
                                        <img src="<?= $image_src ?>" alt="<?= htmlspecialchars($item['nom']) ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 10px;">
                                        <span><?= htmlspecialchars($item['nom']) ?></span>
                                    </div>
                                </td>
                                <td style="padding: 20px 0; text-align: center; vertical-align: middle;"><?= format_price($item['prix']) ?></td>
                                <td style="padding: 20px 0; text-align: center; vertical-align: middle;"><?= $item['quantite'] ?></td>
                                <td style="padding: 20px 0; font-weight: 600; text-align: center; vertical-align: middle; color: #d4a373;"><?= format_price($sous_total) ?></td>
                                <td style="padding: 20px 0; text-align: center; vertical-align: middle;">
                                    <a href="panier.php?action=supprimer&id=<?= $id ?>" style="color: #e74c3c; text-decoration: none; font-size: 0.9rem; padding: 5px 10px; border-radius: 5px; transition: background 0.3s ease;" onmouseover="this.style.background='#fee'" onmouseout="this.style.background='transparent'">Supprimer</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" style="padding: 30px 0; text-align: right; font-weight: 600; font-size: 1.2rem; vertical-align: middle;">Total de la commande :</td>
                            <td style="padding: 30px 0; font-weight: 700; font-size: 1.5rem; color: #d4a373; text-align: center; vertical-align: middle;"><?= format_price($total) ?></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>

                <div style="margin-top: 40px; display: flex; justify-content: space-between; align-items: center; gap: 20px;">
                    <a href="bouquets-upgrade.php" class="text-link" style="text-decoration: none; padding: 10px 0;">Continuer mes achats</a>
                    <?php if (is_logged_in()): ?>
                        <a href="commande-valider-upgrade.php" class="btn btn-dark" style="display: inline-block; padding: 12px 30px; text-decoration: none;">Valider ma commande (<?= format_price($total) ?>)</a>
                    <?php else: ?>
                        <div style="text-align: right;">
                            <p style="margin-bottom: 10px; color: #666; font-size: 0.9rem;">Connectez-vous pour commander</p>
                            <a href="login.php" class="btn btn-dark" style="display: inline-block; padding: 12px 30px; text-decoration: none;">Se connecter</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
