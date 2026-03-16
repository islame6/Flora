<?php
ob_start();
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

if (!is_admin()) {
    header('Location: ../errors/403.php');
    exit();
}

$errors = [];

// Suppression d'un utilisateur
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    // Empêcher de se supprimer soi-même
    if ($id === $_SESSION['user_id']) {
        redirect('utilisateurs.php', "Vous ne pouvez pas supprimer votre propre compte.", "error");
    }
    
    $stmt = $mysqli->prepare("UPDATE utilisateurs SET actif = 0 WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        redirect('utilisateurs.php', "Utilisateur désactivé avec succès.", "success");
    }
}

// Récupération des utilisateurs
$query = "SELECT * FROM utilisateurs ORDER BY role ASC, nom ASC";
$result = $mysqli->query($query);
$utilisateurs = $result->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/../includes/header.php';
?>

<main style="padding: 150px 20px 100px; min-height: 80vh; background: #fcf8f5;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 50px;">
            <div>
                <p class="eyebrow">administration</p>
                <h2 class="section-title">Gestion des Utilisateurs</h2>
            </div>
            <a href="dashboard.php" class="text-link">Retour au Dashboard</a>
        </div>

        <div style="background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; min-width: 800px;">
                <thead>
                    <tr style="text-align: left; border-bottom: 1px solid #eee;">
                        <th style="padding: 15px 0;">Nom / Prénom</th>
                        <th style="padding: 15px 0;">Email</th>
                        <th style="padding: 15px 0;">Rôle</th>
                        <th style="padding: 15px 0;">Statut</th>
                        <th style="padding: 15px 0;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($utilisateurs as $u): ?>
                        <tr style="border-bottom: 1px solid #f9f9f9;">
                            <td style="padding: 15px 0;"><?= htmlspecialchars($u['nom'] . ' ' . $u['prenom']) ?></td>
                            <td style="padding: 15px 0;"><?= htmlspecialchars($u['email']) ?></td>
                            <td style="padding: 15px 0;">
                                <span style="font-weight: 600; font-size: 0.85rem; color: <?= $u['role'] === 'ROLE_ADMIN' ? '#d4a373' : '#666' ?>;">
                                    <?= $u['role'] ?>
                                </span>
                            </td>
                            <td style="padding: 15px 0;">
                                <span style="padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 500; 
                                    <?= $u['actif'] ? 'background: #d4edda; color: #155724;' : 'background: #f8d7da; color: #721c24;' ?>">
                                    <?= $u['actif'] ? 'Actif' : 'Inactif' ?>
                                </span>
                            </td>
                            <td style="padding: 15px 0;">
                                <?php if ($u['id'] !== $_SESSION['user_id']): ?>
                                    <a href="utilisateurs.php?action=delete&id=<?= $u['id'] ?>" 
                                       onclick="return confirm('Désactiver cet utilisateur ?')" 
                                       style="color: #e74c3c; text-decoration: none; font-size: 0.9rem;">
                                        <?= $u['actif'] ? 'Désactiver' : '' ?>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
