<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

if (!is_logged_in()) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Vous devez être connecté']);
    exit();
}

header('Content-Type: application/json');

$bouquet_id = isset($_POST['bouquet_id']) ? (int)$_POST['bouquet_id'] : 0;
$user_id = $_SESSION['user_id'];

if ($bouquet_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Bouquet invalide']);
    exit();
}

// Vérifier si déjà en wishlist
$stmt = $mysqli->prepare("SELECT id FROM wishlists WHERE utilisateur_id = ? AND bouquet_id = ?");
$stmt->bind_param("ii", $user_id, $bouquet_id);
$stmt->execute();
$exists = $stmt->get_result()->num_rows > 0;

if ($exists) {
    // Supprimer de la wishlist
    $stmt = $mysqli->prepare("DELETE FROM wishlists WHERE utilisateur_id = ? AND bouquet_id = ?");
    $stmt->bind_param("ii", $user_id, $bouquet_id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'in_wishlist' => false, 'message' => 'Retiré de la wishlist']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression']);
    }
} else {
    // Ajouter à la wishlist
    $stmt = $mysqli->prepare("INSERT INTO wishlists (utilisateur_id, bouquet_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $bouquet_id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'in_wishlist' => true, 'message' => 'Ajouté à la wishlist']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'ajout']);
    }
}
?>
