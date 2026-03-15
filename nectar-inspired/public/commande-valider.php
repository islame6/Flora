<?php
require_once __DIR__ . '/includes/header.php';

if (!is_logged_in()) {
    redirect('login.php', "Veuillez vous connecter pour valider votre commande.", "error");
}

$panier = isset($_SESSION['panier']) ? $_SESSION['panier'] : [];
if (empty($panier)) {
    redirect('bouquets.php', "Votre panier est vide.", "error");
}

$total = 0;
foreach ($panier as $item) {
    $total += $item['prix'] * $item['quantite'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adresse = clean_input($_POST['adresse']);
    $telephone = clean_input($_POST['telephone']);
    $commentaire = clean_input($_POST['commentaire']);

    if (empty($adresse) || empty($telephone)) {
        $error = "Veuillez remplir les informations de livraison.";
    } else {
        $mysqli->begin_transaction();
        try {
            $stmt = $mysqli->prepare("INSERT INTO commandes (utilisateur_id, total, adresse_livraison, telephone_contact, commentaire) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("idsss", $_SESSION['user_id'], $total, $adresse, $telephone, $commentaire);
            $stmt->execute();
            $commande_id = $mysqli->insert_id;

            $stmt_item = $mysqli->prepare("INSERT INTO commandes_items (commande_id, bouquet_id, quantite, prix_unitaire, sous_total) VALUES (?, ?, ?, ?, ?)");
            foreach ($panier as $bouquet_id => $item) {
                $sous_total = $item['prix'] * $item['quantite'];
                $stmt_item->bind_param("iiidd", $commande_id, $bouquet_id, $item['quantite'], $item['prix'], $sous_total);
                $stmt_item->execute();
                
                // Update stock
                $mysqli->query("UPDATE bouquets SET stock = stock - {$item['quantite']} WHERE id = $bouquet_id");
            }

            $mysqli->commit();
            unset($_SESSION['panier']);
            redirect('mes-commandes.php', "Votre commande a été enregistrée avec succès !", "success");
        } catch (Exception $e) {
            $mysqli->rollback();
            $error = "Une erreur est survenue lors de la validation de votre commande.";
        }
    }
}
?>

<main style="padding: 150px 20px 100px; min-height: 80vh;">
    <div style="max-width: 800px; margin: 0 auto;">
        <p class="eyebrow" style="text-align: center;">dernière étape</p>
        <h2 class="section-title" style="text-align: center; margin-bottom: 50px;">Validation de la Commande</h2>

        <?php if (isset($error)): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <p style="margin: 0;"><?= $error ?></p>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
            <div style="background: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <h3 style="margin-bottom: 25px;">Récapitulatif</h3>
                <div style="margin-bottom: 20px;">
                    <?php foreach ($panier as $item): ?>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                            <span><?= htmlspecialchars($item['nom']) ?> x <?= $item['quantite'] ?></span>
                            <span><?= format_price($item['prix'] * $item['quantite']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div style="border-top: 1px solid #eee; padding-top: 20px; display: flex; justify-content: space-between; font-weight: 700; font-size: 1.2rem;">
                    <span>Total</span>
                    <span style="color: #d4a373;"><?= format_price($total) ?></span>
                </div>
            </div>

            <div style="background: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <h3 style="margin-bottom: 25px;">Informations de Livraison</h3>
                <form method="POST" class="contact-form">
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Adresse complète</label>
                        <textarea name="adresse" rows="3" required style="width: 100%;" placeholder="123 rue des Fleurs, 75000 Paris"></textarea>
                    </div>
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Téléphone de contact</label>
                        <input type="tel" name="telephone" required style="width: 100%;" placeholder="06 01 02 03 04" />
                    </div>
                    <div style="margin-bottom: 30px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Commentaire (optionnel)</label>
                        <textarea name="commentaire" rows="2" style="width: 100%;" placeholder="Instructions de livraison..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-dark full">Confirmer ma commande (<?= format_price($total) ?>)</button>
                </form>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
