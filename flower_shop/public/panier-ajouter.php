<?php
ob_start();
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bouquet_id'])) {
    $bouquet_id = (int)$_POST['bouquet_id'];
    $quantite = isset($_POST['quantite']) ? (int)$_POST['quantite'] : 1;

    // Vérifier si le bouquet existe et est en stock
    $stmt = $mysqli->prepare("SELECT id, nom, prix, stock, image FROM bouquets WHERE id = ? AND actif = 1");
    $stmt->bind_param("i", $bouquet_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($bouquet = $result->fetch_assoc()) {
        if (!isset($_SESSION['panier'])) {
            $_SESSION['panier'] = [];
        }

        if (isset($_SESSION['panier'][$bouquet_id])) {
            $_SESSION['panier'][$bouquet_id]['quantite'] += $quantite;
        } else {
            $_SESSION['panier'][$bouquet_id] = [
                'nom' => $bouquet['nom'],
                'prix' => $bouquet['prix'],
                'quantite' => $quantite,
                'image' => $bouquet['image']
            ];
        }
        redirect('panier.php', "Bouquet ajouté au panier !", "success");
    } else {
        redirect('bouquets.php', "Ce bouquet n'est plus disponible.", "error");
    }
} else {
    redirect('bouquets.php');
}
?>
