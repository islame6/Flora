<?php
ob_start();
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

if (!is_admin()) {
    header('Location: ../errors/403.php');
    exit();
}

$errors = [];
$bouquet = null;

// Suppression d'un bouquet
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $mysqli->prepare("UPDATE bouquets SET actif = 0 WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        redirect('bouquets.php', "Bouquet supprimé avec succès.", "success");
    }
}

// Ajout ou Modification d'un bouquet
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $nom = clean_input($_POST['nom']);
    $description = clean_input($_POST['description']);
    $prix = (float)$_POST['prix'];
    $stock = (int)$_POST['stock'];
    
    if (empty($nom) || $prix <= 0) {
        $errors[] = "Le nom et le prix sont obligatoires.";
    } else {
        $image_name = $_POST['current_image'] ?? '';
        
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload = upload_image($_FILES['image']);
            if ($upload['success']) {
                $image_name = $upload['filename'];
            } else {
                $errors[] = $upload['message'];
            }
        }

        if (empty($errors)) {
            if ($id > 0) {
                $stmt = $mysqli->prepare("UPDATE bouquets SET nom = ?, description = ?, prix = ?, stock = ?, image = ? WHERE id = ?");
                $stmt->bind_param("ssdisi", $nom, $description, $prix, $stock, $image_name, $id);
            } else {
                $stmt = $mysqli->prepare("INSERT INTO bouquets (nom, description, prix, stock, image) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("ssdis", $nom, $description, $prix, $stock, $image_name);
            }
            
            if ($stmt->execute()) {
                redirect('bouquets.php', "Bouquet enregistré avec succès.", "success");
            } else {
                $errors[] = "Une erreur est survenue lors de l'enregistrement.";
            }
        }
    }
}

$query = "SELECT * FROM bouquets WHERE actif = 1 ORDER BY date_creation DESC";
$result = $mysqli->query($query);
$bouquets = $result->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/../includes/header.php';
?>

<main style="padding: 150px 20px 100px; min-height: 80vh; background: #fcf8f5;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 50px;">
            <div>
                <p class="eyebrow">administration</p>
                <h2 class="section-title">Gestion des Bouquets</h2>
            </div>
            <a href="dashboard.php" class="text-link">Retour au Dashboard</a>
        </div>

        <?php if (!empty($errors)): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <?php foreach ($errors as $error): ?>
                    <p style="margin: 0;"><?= $error ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 40px;">
            <!-- Formulaire d'ajout/modification -->
            <div style="background: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); height: fit-content;">
                <h3 style="margin-bottom: 25px; font-family: 'Inter', sans-serif;">Ajouter / Modifier</h3>
                <form method="POST" enctype="multipart/form-data" class="contact-form">
                    <input type="hidden" name="id" id="form-id" value="0">
                    <input type="hidden" name="current_image" id="form-current-image" value="">
                    
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Nom du bouquet</label>
                        <input type="text" name="nom" id="form-nom" required style="width: 100%;" />
                    </div>
                    
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Description</label>
                        <textarea name="description" id="form-description" rows="3" style="width: 100%;"></textarea>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div>
                            <label style="display: block; margin-bottom: 8px; font-weight: 500;">Prix (€)</label>
                            <input type="number" step="0.01" name="prix" id="form-prix" required style="width: 100%;" />
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 8px; font-weight: 500;">Stock</label>
                            <input type="number" name="stock" id="form-stock" required style="width: 100%;" />
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 30px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Image</label>
                        <input type="file" name="image" accept="image/*" style="width: 100%;" />
                        <p style="font-size: 0.8rem; color: #666; margin-top: 5px;">Format : JPG, PNG, WEBP (Max 2Mo)</p>
                    </div>
                    
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" class="btn btn-dark full">Enregistrer</button>
                        <button type="button" onclick="resetForm()" class="btn btn-light" style="width: auto;">Annuler</button>
                    </div>
                </form>
            </div>

            <!-- Liste des bouquets -->
            <div style="background: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <h3 style="margin-bottom: 25px; font-family: 'Inter', sans-serif;">Bouquets existants</h3>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 1px solid #eee;">
                            <th style="padding: 15px 0;">Image</th>
                            <th style="padding: 15px 0;">Nom</th>
                            <th style="padding: 15px 0;">Prix</th>
                            <th style="padding: 15px 0;">Stock</th>
                            <th style="padding: 15px 0;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bouquets as $b): ?>
                            <tr style="border-bottom: 1px solid #f9f9f9;">
                                <td style="padding: 10px 0;">
                                    <?php if ($b['image']): 
                                        $image_path = $b['image'];
                                        $full_upload_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/uploads/' . $image_path;
                                        $full_assets_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/' . $image_path;
                                        
                                        if (file_exists($full_upload_path)) {
                                            $image_src = '/flower_shop/assets/uploads/' . $image_path;
                                        } elseif (file_exists($full_assets_path)) {
                                            $image_src = '/flower_shop/assets/' . $image_path;
                                        } else {
                                            $image_src = '/flower_shop/assets/service-1.jpg';
                                        }
                                    ?>
                                        <div style="width: 50px; height: 50px; background-image: url('<?= $image_src ?>'); background-size: cover; background-position: center; border-radius: 5px; border: 1px solid #ddd;"></div>
                                    <?php else: ?>
                                        <div style="width: 50px; height: 50px; background: #f5f5f5; border-radius: 5px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">🌸</div>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 10px 0;"><?= htmlspecialchars($b['nom']) ?></td>
                                <td style="padding: 10px 0; font-weight: 600;"><?= format_price($b['prix']) ?></td>
                                <td style="padding: 10px 0;"><?= $b['stock'] ?></td>
                                <td style="padding: 10px 0;">
                                    <button onclick="editBouquet(<?= htmlspecialchars(json_encode($b)) ?>)" style="background: none; border: none; color: #3498db; cursor: pointer; padding: 5px; font-size: 0.9rem;">Éditer</button>
                                    <a href="bouquets.php?action=delete&id=<?= $b['id'] ?>" onclick="return confirm('Supprimer ce bouquet ?')" style="color: #e74c3c; text-decoration: none; padding: 5px; font-size: 0.9rem; margin-left: 10px;">Supprimer</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<script>
function editBouquet(bouquet) {
    document.getElementById('form-id').value = bouquet.id;
    document.getElementById('form-nom').value = bouquet.nom;
    document.getElementById('form-description').value = bouquet.description;
    document.getElementById('form-prix').value = bouquet.prix;
    document.getElementById('form-stock').value = bouquet.stock;
    document.getElementById('form-current-image').value = bouquet.image;
    
    document.querySelector('.section-title').textContent = "Modifier : " + bouquet.nom;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function resetForm() {
    document.getElementById('form-id').value = 0;
    document.querySelector('.contact-form').reset();
    document.querySelector('.section-title').textContent = "Gestion des Bouquets";
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
