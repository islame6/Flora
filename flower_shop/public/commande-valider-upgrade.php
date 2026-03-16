<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Support guest checkout et utilisateur connecté
$guest_checkout = !is_logged_in();
$user_id = is_logged_in() ? $_SESSION['user_id'] : null;

$panier = isset($_SESSION['panier']) ? $_SESSION['panier'] : [];
if (empty($panier)) {
    redirect('panier-upgrade.php', "Votre panier est vide.", "error");
}

$total = 0;
foreach ($panier as $item) {
    $total += $item['prix'] * $item['quantite'];
}

// Récupérer les options de livraison (table n'existe pas, options fixes)
$livraison_options = [
    ['id' => 1, 'nom' => 'Livraison Standard', 'description' => 'Livraison standard en 2-3 jours ouvrés', 'prix' => 5.00, 'delai_livraison' => '2-3 jours ouvrés'],
    ['id' => 2, 'nom' => 'Livraison Express', 'description' => 'Livraison rapide le lendemain', 'prix' => 10.00, 'delai_livraison' => 'Livraison le lendemain avant 12h']
];

$errors = [];
$success_message = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Données client
    $nom = clean_input($_POST['nom']);
    $prenom = clean_input($_POST['prenom']);
    $email = clean_input($_POST['email']);
    $telephone = clean_input($_POST['telephone']);
    $adresse = clean_input($_POST['adresse']);
    
    // Options livraison
    $livraison_option_id = isset($_POST['livraison_option_id']) ? (int)$_POST['livraison_option_id'] : 0;
    $commentaire = isset($_POST['commentaire']) ? clean_input($_POST['commentaire']) : '';
    
    // Validation
    if (empty($nom) || empty($prenom) || empty($email) || empty($telephone) || empty($adresse)) {
        $errors[] = "Veuillez remplir tous les champs obligatoires.";
    } elseif ($livraison_option_id === 0) {
        $errors[] = "Veuillez choisir une option de livraison.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email invalide.";
    } else {
        // Récupérer le prix de livraison depuis le tableau (pas de base de données)
        $livraison_option = null;
        foreach ($livraison_options as $option) {
            if ($option['id'] == $livraison_option_id) {
                $livraison_option = $option;
                break;
            }
        }
        $frais_livraison = $livraison_option['prix'] ?? 0;
        
        $total_commande = $total + $frais_livraison;
        
        $mysqli->begin_transaction();
        try {
            // Guest checkout: créer un utilisateur temporaire
            if ($guest_checkout) {
                $temp_password = bin2hex(random_bytes(8));
                $hashed_password = password_hash($temp_password, PASSWORD_DEFAULT);
                
                $stmt_user = $mysqli->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, 'ROLE_USER')");
                $stmt_user->bind_param("ssss", $nom, $prenom, $email, $hashed_password);
                $stmt_user->execute();
                $user_id = $mysqli->insert_id;
            }
            
            // Créer la commande
            $stmt = $mysqli->prepare("
                INSERT INTO commandes (utilisateur_id, total, adresse_livraison, telephone_contact, commentaire) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->bind_param("idsss", $user_id, $total_commande, $adresse, $telephone, $commentaire);
            $stmt->execute();
            $commande_id = $mysqli->insert_id;

            // Ajouter les items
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
            
            // Envoyer email de confirmation (simulation)
            $success_message = "Commande #$commande_id enregistrée avec succès !";
            if ($guest_checkout) {
                $success_message .= " Un compte a été créé pour vous avec l'email $email.";
            }
            
            redirect('confirmation-commande.php?id=' . $commande_id . ($guest_checkout ? '&guest=1' : ''), $success_message, "success");
            
        } catch (Exception $e) {
            $mysqli->rollback();
            $errors[] = "Une erreur est survenue lors de la validation de votre commande: " . $e->getMessage();
        }
    }
}

// Debug: Show errors if any
if (!empty($errors)) {
    echo "<!-- Debug: Erreurs trouvées: " . print_r($errors, true) . " -->";
}

require_once __DIR__ . '/includes/header.php';
?>

<main style="padding: 150px 20px 100px; min-height: 80vh;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <!-- Progress steps -->
        <div style="display: flex; justify-content: center; margin-bottom: 60px;">
            <div style="display: flex; align-items: center; gap: 20px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 40px; height: 40px; background: #d4a373; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600;">✓</div>
                    <span>Panier</span>
                </div>
                <div style="width: 50px; height: 2px; background: #d4a373;"></div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 40px; height: 40px; background: #d4a373; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600;">2</div>
                    <span style="font-weight: 600;">Informations</span>
                </div>
                <div style="width: 50px; height: 2px; background: #e0e0e0;"></div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 40px; height: 40px; background: #e0e0e0; color: #666; border-radius: 50%; display: flex; align-items: center; justify-content: center;">3</div>
                    <span style="color: #666;">Confirmation</span>
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
            <!-- Formulaire -->
            <div>
                <form id="order-form" method="POST">
                    <div style="background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 30px;">
                        <!-- Display errors -->
                        <?php if (!empty($errors)): ?>
                            <div style="background: #fee; border: 1px solid #fcc; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                                <h4 style="color: #e74c3c; margin: 0 0 10px;">⚠️ Erreurs à corriger:</h4>
                                <ul style="margin: 0; padding-left: 20px;">
                                    <?php foreach ($errors as $error): ?>
                                        <li style="color: #e74c3c; margin-bottom: 5px;"><?= htmlspecialchars($error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <h3 style="margin-bottom: 30px; font-size: 1.5rem;">
                            <?= $guest_checkout ? 'Informations de livraison' : 'Finaliser ma commande' ?>
                        </h3>

                        <?php if ($guest_checkout): ?>
                            <div style="background: #e8f5e8; padding: 20px; border-radius: 10px; margin-bottom: 30px; border-left: 4px solid #27ae60;">
                                <h4 style="margin: 0 0 10px; color: #27ae60;">🎉 Commande invité</h4>
                                <p style="margin: 0; color: #666; font-size: 0.9rem;">
                                    Pas besoin de compte ! Un compte sera automatiquement créé pour suivre votre commande.
                                </p>
                            </div>
                        <?php endif; ?>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                            <div>
                                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Nom *</label>
                                <input type="text" name="nom" value="<?= isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ($guest_checkout ? '' : htmlspecialchars($_SESSION['user_nom'])) ?>" required style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 10px;" placeholder="Ex: Dupont" />
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Prénom *</label>
                                <input type="text" name="prenom" value="<?= isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : ($guest_checkout ? '' : htmlspecialchars($_SESSION['user_prenom'])) ?>" required style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 10px;" placeholder="Ex: Marie" />
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                            <div>
                                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Email *</label>
                                <input type="email" name="email" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ($guest_checkout ? '' : htmlspecialchars($_SESSION['user_email'])) ?>" required style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 10px;" placeholder="marie@exemple.com" />
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Téléphone *</label>
                                <input type="tel" name="telephone" value="<?= isset($_POST['telephone']) ? htmlspecialchars($_POST['telephone']) : '' ?>" required style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 10px;" placeholder="06 12 34 56 78" />
                            </div>
                        </div>

                        <div style="margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Adresse de livraison *</label>
                            <textarea name="adresse" rows="3" required style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 10px;" placeholder="123 rue des Fleurs, 75000 Paris"><?= isset($_POST['adresse']) ? htmlspecialchars($_POST['adresse']) : '' ?></textarea>
                        </div>

                        <div style="margin-bottom: 30px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Commentaire (optionnel)</label>
                            <textarea name="commentaire" rows="2" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 10px;" placeholder="Instructions de livraison, message pour le destinataire..."><?= isset($_POST['commentaire']) ? htmlspecialchars($_POST['commentaire']) : '' ?></textarea>
                        </div>

                        <!-- Options de livraison -->
                        <h4 style="margin-bottom: 20px; margin-top: 40px;">Choisissez votre livraison</h4>
                        <div style="display: grid; gap: 15px; margin-bottom: 40px;">
                            <?php foreach ($livraison_options as $option): ?>
                                <label style="display: flex; align-items: center; gap: 15px; cursor: pointer; padding: 20px; border: 2px solid #f0f0f0; border-radius: 10px; transition: all 0.3s ease;" onmouseover="this.style.borderColor='#d4a373'" onmouseout="this.style.borderColor='#f0f0f0'">
                                    <input type="radio" name="livraison_option_id" value="<?= $option['id'] ?>" required <?= $option['id'] == 1 ? 'checked' : '' ?>>
                                    <div style="flex: 1;">
                                        <div style="font-weight: 600;"><?= htmlspecialchars($option['nom']) ?></div>
                                        <div style="font-size: 0.9rem; color: #666;"><?= htmlspecialchars($option['description']) ?></div>
                                        <div style="font-size: 0.85rem; color: #d4a373; margin-top: 5px;"><?= htmlspecialchars($option['delai_livraison']) ?></div>
                                    </div>
                                    <div style="font-weight: 600; color: #d4a373; font-size: 1.1rem;"><?= format_price($option['prix']) ?></div>
                                </label>
                            <?php endforeach; ?>
                        </div>

                        <button type="submit" class="btn btn-dark full" style="padding: 15px; font-size: 16px;">
                            Confirmer ma commande
                        </button>
                    </div>
                </form>
            </div>

            <!-- Récapitulatif -->
            <div>
                <div style="background: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); position: sticky; top: 150px;">
                    <h4 style="margin-bottom: 25px;">Récapitulatif</h4>
                    
                    <!-- Articles -->
                    <div style="margin-bottom: 25px; max-height: 300px; overflow-y: auto;">
                        <?php foreach ($panier as $item): ?>
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #f0f0f0;">
                                <div style="display: flex; align-items: center; gap: 15px;">
                                    <?php 
                                    $image_path = $item['image'] ?: 'service-1.jpg';
                                    // Check if image exists in uploads first, then fallback to assets
                                    $full_upload_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/uploads/' . $image_path;
                                    if (file_exists($full_upload_path) && !empty($item['image'])) {
                                        $image_src = '/flower_shop/assets/uploads/' . $image_path;
                                    } else {
                                        $image_src = '/flower_shop/assets/' . $image_path;
                                    }
                                    ?>
                                        <img src="<?= $image_src ?>" alt="<?= htmlspecialchars($item['nom']) ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                                    <div>
                                        <div style="font-weight: 600; font-size: 0.9rem;"><?= htmlspecialchars($item['nom']) ?></div>
                                        <div style="color: #666; font-size: 0.85rem;">Quantité: <?= $item['quantite'] ?></div>
                                    </div>
                                </div>
                                <div style="font-weight: 600;"><?= format_price($item['prix'] * $item['quantite']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Totaux -->
                    <div style="border-top: 1px solid #eee; padding-top: 20px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                            <span style="color: #666;">Sous-total</span>
                            <span><?= format_price($total) ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                            <span style="color: #666;">Livraison</span>
                            <span id="livraison-recap"><?= format_price($livraison_options[0]['prix']) ?></span>
                        </div>
                        <div style="border-top: 1px solid #eee; padding-top: 15px; display: flex; justify-content: space-between; font-size: 1.2rem; font-weight: 700;">
                            <span>Total</span>
                            <span id="total-recap" style="color: #d4a373;"><?= format_price($total + $livraison_options[0]['prix']) ?></span>
                        </div>
                    </div>

                    <!-- Sécurité -->
                    <div style="margin-top: 25px; padding-top: 25px; border-top: 1px solid #eee;">
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                            <span style="font-size: 1.2rem;">🔒</span>
                            <span style="font-weight: 600; font-size: 0.9rem;">Paiement sécurisé</span>
                        </div>
                        <p style="color: #666; font-size: 0.85rem; margin: 0;">
                            Vos informations sont protégées par cryptage SSL.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
// Mettre à jour les totaux quand on change l'option de livraison
document.querySelectorAll('input[name="livraison_option_id"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const prixText = this.closest('label').querySelector('div:last-child').textContent;
        const prix = parseFloat(prixText.replace('€', '').replace(',', '.').replace(/\s/g, '').trim());
        const total = <?= (float)$total ?> + prix;
        
        document.getElementById('livraison-recap').textContent = formatPrice(prix);
        document.getElementById('total-recap').textContent = formatPrice(total);
    });
});

function formatPrice(prix) {
    return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' }).format(prix);
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
