<?php
require_once __DIR__ . '/includes/header.php';

if (!is_logged_in()) {
    redirect('login.php', "Veuillez vous connecter pour voir les détails de votre commande.", "error");
}

$commande_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];

// Règle Owner : Vérifier si la commande appartient à l'utilisateur (ou si c'est un admin)
$stmt = $mysqli->prepare("SELECT * FROM commandes WHERE id = ?");
$stmt->bind_param("i", $commande_id);
$stmt->execute();
$commande = $stmt->get_result()->fetch_assoc();

if (!$commande) {
    redirect('mes-commandes.php', "Commande non trouvée.", "error");
}

if ($commande['utilisateur_id'] != $user_id && !is_admin()) {
    // Redirection vers 403 si l'utilisateur essaie de voir une commande qui ne lui appartient pas
    header('Location: errors/403.php');
    exit();
}

// Récupérer les items de la commande
$stmt_items = $mysqli->prepare("
    SELECT ci.*, b.nom as bouquet_nom, b.image 
    FROM commandes_items ci 
    LEFT JOIN bouquets b ON ci.bouquet_id = b.id 
    WHERE ci.commande_id = ?
");
$stmt_items->bind_param("i", $commande_id);
$stmt_items->execute();
$items = $stmt_items->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<main style="padding: 150px 20px 100px; min-height: 80vh;">
    <div style="max-width: 900px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
            <div>
                <p class="eyebrow">détails commande</p>
                <h2 class="section-title">Commande #<?= $commande['id'] ?></h2>
            </div>
            <a href="mes-commandes.php" class="text-link">Retour à la liste</a>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
            <div style="background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <h3 style="margin-bottom: 30px; font-family: 'Inter', sans-serif;">Articles commandés</h3>
                <?php foreach ($items as $item): ?>
                    <div style="display: flex; gap: 20px; padding: 20px 0; border-bottom: 1px solid #eee;">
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
                        <div style="width: 80px; height: 80px; background-image: url('<?= $image_src ?>'); background-size: cover; background-position: center; border-radius: 10px;"></div>
                        <div style="flex: 1;">
                            <h4 style="margin: 0 0 5px;"><?= htmlspecialchars($item['bouquet_nom'] ?: 'Bouquet supprimé') ?></h4>
                            <p style="color: #666; margin: 0;"><?= $item['quantite'] ?> x <?= format_price($item['prix_unitaire']) ?></p>
                        </div>
                        <div style="font-weight: 600;"><?= format_price($item['sous_total']) ?></div>
                    </div>
                <?php endforeach; ?>
                <div style="padding-top: 25px; text-align: right;">
                    <span style="font-size: 1.1rem; color: #666;">Total de la commande :</span>
                    <span style="font-size: 1.8rem; font-weight: 700; color: #d4a373; margin-left: 15px;"><?= format_price($commande['total']) ?></span>
                </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 30px;">
                <div style="background: #fcf8f5; padding: 30px; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.02);">
                    <h3 style="margin-bottom: 20px; font-size: 1.2rem;">Statut</h3>
                    <span style="display: inline-block; padding: 8px 18px; border-radius: 25px; font-weight: 600; font-size: 0.9rem;
                        <?php
                        switch($commande['statut']) {
                            case 'en_attente': echo 'background: #fff3cd; color: #856404;'; break;
                            case 'confirmee': echo 'background: #d1ecf1; color: #0c5460;'; break;
                            case 'expediee': echo 'background: #d4edda; color: #155724;'; break;
                            case 'livree': echo 'background: #cce5ff; color: #004085;'; break;
                            case 'annulee': echo 'background: #f8d7da; color: #721c24;'; break;
                        }
                        ?>">
                        <?= ucfirst(str_replace('_', ' ', $commande['statut'])) ?>
                    </span>
                    <p style="margin-top: 15px; font-size: 0.9rem; color: #666;">Passée le <?= date('d/m/Y à H:i', strtotime($commande['date_commande'])) ?></p>
                </div>

                <div style="background: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                    <h3 style="margin-bottom: 20px; font-size: 1.2rem;">Livraison</h3>
                    <p style="font-weight: 600; margin-bottom: 5px;">Adresse :</p>
                    <p style="color: #666; margin-bottom: 20px; line-height: 1.5;"><?= nl2br(htmlspecialchars($commande['adresse_livraison'])) ?></p>
                    <p style="font-weight: 600; margin-bottom: 5px;">Téléphone :</p>
                    <p style="color: #666;"><?= htmlspecialchars($commande['telephone_contact']) ?></p>
                    <?php if ($commande['commentaire']): ?>
                        <p style="font-weight: 600; margin-top: 20px; margin-bottom: 5px;">Note :</p>
                        <p style="color: #666; font-style: italic;"><?= htmlspecialchars($commande['commentaire']) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
