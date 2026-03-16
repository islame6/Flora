<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

if (!is_logged_in()) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit();
}

header('Content-Type: application/json');
$user_id = $_SESSION['user_id'];

$stmt = $mysqli->prepare("DELETE FROM wishlists WHERE utilisateur_id = ?");
$stmt->bind_param("i", $user_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Wishlist vidée']);
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur']);
}
?>
