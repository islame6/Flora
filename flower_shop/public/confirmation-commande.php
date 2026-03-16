<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$commande_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$guest_checkout = isset($_GET['guest']);

if ($commande_id <= 0) {
    redirect('bouquets-upgrade.php', "Commande non trouvée.", "error");
}

// Récupérer les détails de la commande
$stmt = $mysqli->prepare("
    SELECT c.*, u.nom, u.prenom, u.email
    FROM commandes c
    LEFT JOIN utilisateurs u ON c.utilisateur_id = u.id
    WHERE c.id = ?
");
$stmt->bind_param("i", $commande_id);
$stmt->execute();
$commande = $stmt->get_result()->fetch_assoc();

if (!$commande) {
    redirect('bouquets-upgrade.php', "Commande non trouvée.", "error");
}

// Récupérer les items
$stmt_items = $mysqli->prepare("
    SELECT ci.*, b.nom as bouquet_nom, b.image
    FROM commandes_items ci
    LEFT JOIN bouquets b ON ci.bouquet_id = b.id
    WHERE ci.commande_id = ?
");
$stmt_items->bind_param("i", $commande_id);
$stmt_items->execute();
$items = $stmt_items->get_result()->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/includes/header.php';
?>

<main style="padding: 150px 20px 100px; min-height: 80vh;">
    <div style="max-width: 800px; margin: 0 auto;">
        <!-- Success Animation -->
        <div style="text-align: center; margin-bottom: 60px;">
            <div style="font-size: 6rem; margin-bottom: 20px; animation: successBounce 1s ease-out;">🎉</div>
            <h1 style="font-size: 2.5rem; margin-bottom: 15px; color: #27ae60;">Commande confirmée !</h1>
            <p style="font-size: 1.2rem; color: #666; margin-bottom: 10px;">
                Merci pour votre confiance, <?= htmlspecialchars($commande['prenom']) ?> !
            </p>
            <p style="color: #666;">
                Votre commande #<?= str_pad($commande['id'], 6, '0', STR_PAD_LEFT) ?> a été enregistrée avec succès.
            </p>
        </div>

        <!-- Commande Details -->
        <div style="background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 30px;">
            <h3 style="margin-bottom: 30px; font-size: 1.5rem;">Détails de la commande</h3>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
                <div>
                    <h4 style="margin-bottom: 15px; color: #333;">Informations client</h4>
                    <p style="margin: 5px 0;"><strong><?= htmlspecialchars($commande['prenom'] . ' ' . $commande['nom']) ?></strong></p>
                    <p style="margin: 5px 0; color: #666;"><?= htmlspecialchars($commande['email']) ?></p>
                    <p style="margin: 5px 0; color: #666;"><?= htmlspecialchars($commande['telephone_contact']) ?></p>
                </div>
                
                <div>
                    <h4 style="margin-bottom: 15px; color: #333;">Livraison</h4>
                    <p style="margin: 5px 0;"><strong>Livraison Standard</strong></p>
                    <p style="margin: 5px 0; color: #666;">2-3 jours ouvrés</p>
                    <p style="margin: 5px 0; color: #666;"><?= nl2br(htmlspecialchars($commande['adresse_livraison'])) ?></p>
                </div>
            </div>

            <!-- Articles -->
            <div style="margin-bottom: 30px;">
                <h4 style="margin-bottom: 20px; color: #333;">Articles commandés</h4>
                <div style="border: 1px solid #eee; border-radius: 10px; overflow: hidden;">
                    <?php foreach ($items as $item): ?>
                        <div style="display: flex; align-items: center; gap: 20px; padding: 20px; border-bottom: 1px solid #f0f0f0;">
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
                            <img src="<?= $image_src ?>" alt="<?= htmlspecialchars($item['bouquet_nom']) ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 10px;">
                            <div style="flex: 1;">
                                <h5 style="margin: 0 0 5px;"><?= htmlspecialchars($item['bouquet_nom']) ?></h5>
                                <p style="margin: 0; color: #666; font-size: 0.9rem;">Quantité: <?= $item['quantite'] ?></p>
                            </div>
                            <div style="font-weight: 600; color: #d4a373;"><?= format_price($item['sous_total']) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Total -->
            <div style="border-top: 1px solid #eee; padding-top: 20px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="margin: 5px 0; color: #666;">Sous-total</p>
                    <p style="margin: 5px 0; color: #666;">Livraison</p>
                    <p style="margin: 10px 0 0; font-size: 1.3rem; font-weight: 700; color: #333;">Total</p>
                </div>
                <div style="text-align: right;">
                    <p style="margin: 5px 0; color: #666;"><?= format_price($commande['total'] - 5.00) ?></p>
                    <p style="margin: 5px 0; color: #666;"><?= format_price(5.00) ?></p>
                    <p style="margin: 10px 0 0; font-size: 1.3rem; font-weight: 700; color: #d4a373;"><?= format_price($commande['total']) ?></p>
                </div>
            </div>
        </div>

        <!-- Next Steps -->
        <div style="background: #f8f9fa; padding: 30px; border-radius: 20px; margin-bottom: 30px;">
            <h4 style="margin-bottom: 20px; color: #333;">Prochaines étapes</h4>
            <div style="display: grid; gap: 15px;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="width: 40px; height: 40px; background: #27ae60; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600;">1</div>
                    <div>
                        <strong>Confirmation par email</strong>
                        <p style="margin: 5px 0; color: #666; font-size: 0.9rem;">Un email de confirmation a été envoyé à <?= htmlspecialchars($commande['email']) ?></p>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="width: 40px; height: 40px; background: #3498db; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600;">2</div>
                    <div>
                        <strong>Préparation de votre commande</strong>
                        <p style="margin: 5px 0; color: #666; font-size: 0.9rem;">Nos fleuristes préparent vos bouquets avec soin</p>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="width: 40px; height: 40px; background: #d4a373; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600;">3</div>
                    <div>
                        <strong>Livraison</strong>
                        <p style="margin: 5px 0; color: #666; font-size: 0.9rem;">Livraison selon l'option choisie (2-3 jours ouvrés)</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Guest Account Info -->
        <?php if ($guest_checkout): ?>
            <div style="background: #e8f5e8; padding: 25px; border-radius: 15px; margin-bottom: 30px; border-left: 4px solid #27ae60;">
                <h4 style="margin: 0 0 15px; color: #27ae60;">🎁 Votre compte a été créé !</h4>
                <p style="margin: 0 0 10px; color: #666;">
                    Un compte a été automatiquement créé avec l'email <strong><?= htmlspecialchars($commande['email']) ?></strong>
                </p>
                <p style="margin: 0 0 15px; color: #666;">
                    Vous pouvez maintenant suivre votre commande et bénéficier d'avantages exclusifs.
                </p>
                <div style="display: flex; gap: 15px;">
                    <a href="login.php" class="btn btn-dark">Me connecter</a>
                    <a href="bouquets-upgrade.php" class="btn btn-light">Continuer mes achats</a>
                </div>
            </div>
        <?php endif; ?>

        <!-- Actions -->
        <div style="display: flex; gap: 15px; justify-content: center;">
            <a href="bouquets-upgrade.php" class="btn btn-dark" style="padding: 15px 30px;">Continuer mes achats</a>
            <?php if (!$guest_checkout): ?>
                <a href="mes-commandes.php" class="btn btn-light" style="padding: 15px 30px;">Voir mes commandes</a>
            <?php endif; ?>
        </div>
    </div>
</main>

<style>
@keyframes successBounce {
    0% { transform: scale(0); opacity: 0; }
    50% { transform: scale(1.2); }
    100% { transform: scale(1); opacity: 1; }
}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
