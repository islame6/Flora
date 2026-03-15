<?php
require_once __DIR__ . '/includes/header.php';

$panier = isset($_SESSION['panier']) ? $_SESSION['panier'] : [];
$total = 0;

if (isset($_GET['action']) && $_GET['action'] === 'supprimer' && isset($_GET['id'])) {
    $id_a_supprimer = (int)$_GET['id'];
    if (isset($_SESSION['panier'][$id_a_supprimer])) {
        unset($_SESSION['panier'][$id_a_supprimer]);
        redirect('panier.php', "Article supprimé du panier.", "success");
    }
}
?>

<main style="padding: 150px 20px 100px; min-height: 80vh;">
    <div style="max-width: 1000px; margin: 0 auto;">
        <p class="eyebrow" style="text-align: center;">votre sélection</p>
        <h2 class="section-title" style="text-align: center; margin-bottom: 50px;">Mon Panier</h2>

        <?php if (empty($panier)): ?>
            <div style="text-align: center; padding: 50px; background: #fff; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <p style="font-size: 1.2rem; margin-bottom: 30px;">Votre panier est vide pour le moment.</p>
                <a href="bouquets.php" class="btn btn-dark">Découvrir nos bouquets</a>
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
                                <td style="padding: 20px 0; font-weight: 500;"><?= htmlspecialchars($item['nom']) ?></td>
                                <td style="padding: 20px 0;"><?= format_price($item['prix']) ?></td>
                                <td style="padding: 20px 0;"><?= $item['quantite'] ?></td>
                                <td style="padding: 20px 0; font-weight: 600;"><?= format_price($sous_total) ?></td>
                                <td style="padding: 20px 0;">
                                    <a href="panier.php?action=supprimer&id=<?= $id ?>" style="color: #e74c3c; text-decoration: none; font-size: 0.9rem;">Supprimer</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" style="padding: 30px 0; text-align: right; font-weight: 600; font-size: 1.2rem;">Total de la commande :</td>
                            <td style="padding: 30px 0; font-weight: 700; font-size: 1.5rem; color: #d4a373;"><?= format_price($total) ?></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>

                <div style="margin-top: 40px; display: flex; justify-content: space-between; align-items: center;">
                    <a href="bouquets.php" class="text-link">Continuer mes achats</a>
                    <?php if (is_logged_in()): ?>
                        <a href="commande-valider.php" class="btn btn-dark">Valider ma commande</a>
                    <?php else: ?>
                        <div style="text-align: right;">
                            <p style="margin-bottom: 10px; color: #666;">Connectez-vous pour commander</p>
                            <a href="login.php" class="btn btn-dark">Se connecter</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
