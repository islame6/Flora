<?php
ob_start();
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

if (!is_admin()) {
    header('Location: ../errors/403.php');
    exit();
}

// Statistiques rapides
$total_commandes = $mysqli->query("SELECT COUNT(*) FROM commandes")->fetch_row()[0];
$total_utilisateurs = $mysqli->query("SELECT COUNT(*) FROM utilisateurs WHERE role = 'ROLE_USER'")->fetch_row()[0];
$total_bouquets = $mysqli->query("SELECT COUNT(*) FROM bouquets")->fetch_row()[0];
$chiffre_affaires = $mysqli->query("SELECT SUM(total) FROM commandes WHERE statut != 'annulee'")->fetch_row()[0] ?? 0;

// Dernières commandes
$dernieres_commandes = $mysqli->query("
    SELECT c.*, u.nom, u.prenom 
    FROM commandes c 
    JOIN utilisateurs u ON c.utilisateur_id = u.id 
    ORDER BY c.date_commande DESC LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/../includes/header.php';
?>

<main style="padding: 150px 20px 100px; min-height: 80vh; background: #fcf8f5;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 50px;">
            <div>
                <p class="eyebrow">administration</p>
                <h2 class="section-title">Tableau de Bord</h2>
            </div>
            <div style="display: flex; gap: 15px;">
                <a href="bouquets.php" class="btn btn-dark">Gérer les Bouquets</a>
                <a href="commandes.php" class="btn btn-light">Toutes les Commandes</a>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 25px; margin-bottom: 60px;">
            <div style="background: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center;">
                <p style="color: #666; font-weight: 600; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; margin-bottom: 10px;">Commandes</p>
                <h3 style="font-size: 2.5rem; color: #d4a373; margin: 0;"><?= $total_commandes ?></h3>
            </div>
            <div style="background: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center;">
                <p style="color: #666; font-weight: 600; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; margin-bottom: 10px;">Utilisateurs</p>
                <h3 style="font-size: 2.5rem; color: #d4a373; margin: 0;"><?= $total_utilisateurs ?></h3>
            </div>
            <div style="background: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center;">
                <p style="color: #666; font-weight: 600; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; margin-bottom: 10px;">Bouquets</p>
                <h3 style="font-size: 2.5rem; color: #d4a373; margin: 0;"><?= $total_bouquets ?></h3>
            </div>
            <div style="background: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center;">
                <p style="color: #666; font-weight: 600; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; margin-bottom: 10px;">Chiffre d'Affaires</p>
                <h3 style="font-size: 2.5rem; color: #d4a373; margin: 0;"><?= format_price($chiffre_affaires) ?></h3>
            </div>
        </div>

        <div style="background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
            <h3 style="margin-bottom: 30px; font-family: 'Inter', sans-serif;">Dernières Commandes</h3>
            <?php if (empty($dernieres_commandes)): ?>
                <p style="text-align: center; color: #666; padding: 20px;">Aucune commande pour le moment.</p>
            <?php else: ?>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 1px solid #eee;">
                            <th style="padding: 15px 0;">Client</th>
                            <th style="padding: 15px 0;">Date</th>
                            <th style="padding: 15px 0;">Total</th>
                            <th style="padding: 15px 0;">Statut</th>
                            <th style="padding: 15px 0;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dernieres_commandes as $commande): ?>
                            <tr style="border-bottom: 1px solid #f9f9f9;">
                                <td style="padding: 15px 0;"><?= htmlspecialchars($commande['prenom'] . ' ' . $commande['nom']) ?></td>
                                <td style="padding: 15px 0;"><?= date('d/m/Y H:i', strtotime($commande['date_commande'])) ?></td>
                                <td style="padding: 15px 0; font-weight: 600; color: #d4a373;"><?= format_price($commande['total']) ?></td>
                                <td style="padding: 15px 0;">
                                    <span style="padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 500; 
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
                                <td style="padding: 15px 0;">
                                    <a href="commande-detail.php?id=<?= $commande['id'] ?>" class="text-link" style="font-size: 0.9rem;">Détails</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
