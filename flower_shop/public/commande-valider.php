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

$livraison_options = [
    ['id' => 1, 'nom' => 'Standard', 'prix' => 5.00, 'delai' => '3-5 jours'],
    ['id' => 2, 'nom' => 'Express', 'prix' => 12.00, 'delai' => '24-48h'],
    ['id' => 3, 'nom' => 'Retrait boutique', 'prix' => 0.00, 'delai' => 'Immédiat']
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adresse = clean_input($_POST['adresse']);
    $telephone = clean_input($_POST['telephone']);
    $commentaire = clean_input($_POST['commentaire']);
    $livraison_id = (int)$_POST['livraison_option_id'];

    $frais_livraison = 0;
    foreach ($livraison_options as $opt) {
        if ($opt['id'] === $livraison_id) {
            $frais_livraison = $opt['prix'];
            break;
        }
    }

    $total_final = $total + $frais_livraison;

    if (empty($adresse) || empty($telephone)) {
        $error = "Veuillez remplir les informations de livraison.";
    } else {
        $mysqli->begin_transaction();
        try {
            $stmt = $mysqli->prepare("INSERT INTO commandes (utilisateur_id, total, adresse_livraison, telephone_contact, commentaire, frais_livraison) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("idsssd", $_SESSION['user_id'], $total_final, $adresse, $telephone, $commentaire, $frais_livraison);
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
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Mode de livraison</label>
                        <div style="display: grid; gap: 10px;">
                            <?php foreach ($livraison_options as $opt): ?>
                                <label style="display: flex; align-items: center; gap: 10px; padding: 12px; border: 1px solid #eee; border-radius: 10px; cursor: pointer;">
                                    <input type="radio" name="livraison_option_id" value="<?= $opt['id'] ?>" <?= $opt['id'] == 1 ? 'checked' : '' ?> onchange="updateTotalWithShipping(<?= $opt['prix'] ?>)">
                                    <div style="flex: 1;">
                                        <div style="font-weight: 600;"><?= $opt['nom'] ?> (<?= format_price($opt['prix']) ?>)</div>
                                        <div style="font-size: 0.8rem; color: #666;"><?= $opt['delai'] ?></div>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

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
                    <button type="submit" id="btn-submit" class="btn btn-dark full">Confirmer ma commande (<?= format_price($total + 5.0) ?>)</button>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
function updateTotalWithShipping(shippingPrice) {
    const baseTotal = <?= (float)$total ?>;
    const finalTotal = baseTotal + shippingPrice;
    const formattedPrice = new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' }).format(finalTotal);
    document.getElementById('btn-submit').textContent = `Confirmer ma commande (${formattedPrice})`;
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
