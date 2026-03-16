<?php
ob_start();
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

if (!is_admin()) {
    header('Location: ../errors/403.php');
    exit();
}

// Mise à jour du statut d'une commande
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['commande_id']) && isset($_POST['nouveau_statut'])) {
    $id = (int)$_POST['commande_id'];
    $statut = $_POST['nouveau_statut'];
    
    $stmt = $mysqli->prepare("UPDATE commandes SET statut = ? WHERE id = ?");
    $stmt->bind_param("si", $statut, $id);
    if ($stmt->execute()) {
        redirect('commandes.php', "Statut de la commande #$id mis à jour.", "success");
    }
}

$query = "
    SELECT c.*, u.nom, u.prenom 
    FROM commandes c 
    JOIN utilisateurs u ON c.utilisateur_id = u.id 
    ORDER BY c.date_commande DESC
";
$result = $mysqli->query($query);
$commandes = $result->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/../includes/header.php';
?>

<main style="padding: 150px 20px 100px; min-height: 80vh; background: #fcf8f5;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 50px;">
            <div>
                <p class="eyebrow">administration</p>
                <h2 class="section-title">Toutes les Commandes</h2>
            </div>
            <a href="dashboard.php" class="text-link">Retour au Dashboard</a>
        </div>

        <div style="background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow-x: auto;">
            <?php if (empty($commandes)): ?>
                <p style="text-align: center; color: #666; padding: 20px;">Aucune commande pour le moment.</p>
            <?php else: ?>
                <table style="width: 100%; border-collapse: collapse; min-width: 800px;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 1px solid #eee;">
                            <th style="padding: 15px 0;">ID</th>
                            <th style="padding: 15px 0;">Client</th>
                            <th style="padding: 15px 0;">Date</th>
                            <th style="padding: 15px 0;">Total</th>
                            <th style="padding: 15px 0;">Statut</th>
                            <th style="padding: 15px 0;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($commandes as $c): ?>
                            <tr style="border-bottom: 1px solid #f9f9f9;">
                                <td style="padding: 15px 0;">#<?= $c['id'] ?></td>
                                <td style="padding: 15px 0;"><?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']) ?></td>
                                <td style="padding: 15px 0;"><?= date('d/m/Y H:i', strtotime($c['date_commande'])) ?></td>
                                <td style="padding: 15px 0; font-weight: 600; color: #d4a373;"><?= format_price($c['total']) ?></td>
                                <td style="padding: 15px 0;">
                                    <form action="commandes.php" method="POST" style="display: inline-block;">
                                        <input type="hidden" name="commande_id" value="<?= $c['id'] ?>">
                                        <select name="nouveau_statut" onchange="this.form.submit()" style="padding: 5px 10px; border-radius: 20px; border: 1px solid #ddd; font-size: 0.85rem; cursor: pointer;
                                            <?php
                                            switch($c['statut']) {
                                                case 'en_attente': echo 'background: #fff3cd; color: #856404;'; break;
                                                case 'confirmee': echo 'background: #d1ecf1; color: #0c5460;'; break;
                                                case 'expediee': echo 'background: #d4edda; color: #155724;'; break;
                                                case 'livree': echo 'background: #cce5ff; color: #004085;'; break;
                                                case 'annulee': echo 'background: #f8d7da; color: #721c24;'; break;
                                            }
                                            ?>">
                                            <option value="en_attente" <?= $c['statut'] === 'en_attente' ? 'selected' : '' ?>>En attente</option>
                                            <option value="confirmee" <?= $c['statut'] === 'confirmee' ? 'selected' : '' ?>>Confirmée</option>
                                            <option value="expediee" <?= $c['statut'] === 'expediee' ? 'selected' : '' ?>>Expédiée</option>
                                            <option value="livree" <?= $c['statut'] === 'livree' ? 'selected' : '' ?>>Livrée</option>
                                            <option value="annulee" <?= $c['statut'] === 'annulee' ? 'selected' : '' ?>>Annulée</option>
                                        </select>
                                    </form>
                                </td>
                                <td style="padding: 15px 0;">
                                    <a href="commande-detail.php?id=<?= $c['id'] ?>" class="text-link" style="font-size: 0.9rem;">Détails</a>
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
