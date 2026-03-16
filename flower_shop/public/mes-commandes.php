<?php
require_once __DIR__ . '/includes/header.php';

if (!is_logged_in()) {
    redirect('login.php', "Veuillez vous connecter pour voir vos commandes.", "error");
}

$user_id = $_SESSION['user_id'];
$stmt = $mysqli->prepare("SELECT * FROM commandes WHERE utilisateur_id = ? ORDER BY date_commande DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$commandes = $result->fetch_all(MYSQLI_ASSOC);
?>

<main style="padding: 150px 20px 100px; min-height: 80vh;">
    <div style="max-width: 1000px; margin: 0 auto;">
        <p class="eyebrow" style="text-align: center;">historique</p>
        <h2 class="section-title" style="text-align: center !important; margin-bottom: 50px; display: block; margin-left: auto; margin-right: auto; max-width: 100% !important; width: 100%;">Mes Commandes</h2>

        <?php if (empty($commandes)): ?>
            <div style="text-align: center; padding: 50px; background: #fff; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <p style="font-size: 1.2rem; margin-bottom: 30px;">Vous n'avez pas encore passé de commande.</p>
                <a href="bouquets.php" class="btn btn-dark">Découvrir nos bouquets</a>
            </div>
        <?php else: ?>
            <div style="background: #fff; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #fcf8f5; text-align: left;">
                            <th style="padding: 20px; font-weight: 600;">Commande</th>
                            <th style="padding: 20px; font-weight: 600;">Articles</th>
                            <th style="padding: 20px; font-weight: 600;">Date</th>
                            <th style="padding: 20px; font-weight: 600;">Statut</th>
                            <th style="padding: 20px; font-weight: 600;">Total</th>
                            <th style="padding: 20px; font-weight: 600;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($commandes as $commande): ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 20px;">
                                    <?php 
                                    $image_path = $commande['image'] ?: 'service-1.jpg';
                                    $full_upload_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/uploads/' . $image_path;
                                    $full_assets_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/' . $image_path;
                                    
                                    if (file_exists($full_upload_path) && !empty($commande['image'])) {
                                        $image_src = '/flower_shop/assets/uploads/' . $image_path;
                                    } elseif (file_exists($full_assets_path)) {
                                        $image_src = '/flower_shop/assets/' . $image_path;
                                    } else {
                                        $image_src = '/flower_shop/assets/service-1.jpg';
                                    }
                                    ?>
                                    <img src="<?= $image_src ?>" alt="Order #<?= $commande['id'] ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                                </td>
                                <td style="padding: 20px; font-weight: 600;">#<?= str_pad($commande['id'], 6, '0', STR_PAD_LEFT) ?></td>
                                <td style="padding: 20px;"><?= date('d/m/Y H:i', strtotime($commande['date_commande'])) ?></td>
                                <td style="padding: 20px;">
                                    <span style="padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 500; 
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
                                </td>
                                <td style="padding: 20px; font-weight: 600; color: #d4a373;"><?= format_price($commande['total']) ?></td>
                                <td style="padding: 20px;">
                                    <a href="commande-detail.php?id=<?= $commande['id'] ?>" class="text-link" style="font-size: 0.9rem;">Détails</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
