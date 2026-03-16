<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

if (!is_logged_in()) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Vous devez être connecté']);
    exit();
}

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$bouquet_id = isset($data['bouquet_id']) ? (int)$data['bouquet_id'] : 0;
$note = isset($data['note']) ? (int)$data['note'] : 0;
$titre = isset($data['titre']) ? clean_input($data['titre']) : '';
$commentaire = isset($data['commentaire']) ? clean_input($data['commentaire']) : '';
$user_id = $_SESSION['user_id'];

if ($bouquet_id <= 0 || $note < 1 || $note > 5 || empty($titre)) {
    echo json_encode(['success' => false, 'message' => 'Données invalides']);
    exit();
}

// Vérifier si l'utilisateur a déjà commandé ce bouquet (optionnel mais recommandé)
$stmt_check = $mysqli->prepare("
    SELECT ci.id FROM commandes_items ci
    JOIN commandes c ON ci.commande_id = c.id
    WHERE c.utilisateur_id = ? AND ci.bouquet_id = ? AND c.statut != 'annulee'
    LIMIT 1
");
$stmt_check->bind_param("ii", $user_id, $bouquet_id);
$stmt_check->execute();
$has_ordered = $stmt_check->get_result()->num_rows > 0;

if (!$has_ordered) {
    echo json_encode(['success' => false, 'message' => 'Vous devez avoir commandé ce bouquet pour donner votre avis']);
    exit();
}

// Vérifier si l'utilisateur a déjà laissé un avis
$stmt_existing = $mysqli->prepare("SELECT id FROM reviews WHERE utilisateur_id = ? AND bouquet_id = ?");
$stmt_existing->bind_param("ii", $user_id, $bouquet_id);
$stmt_existing->execute();
$existing_review = $stmt_existing->get_result()->num_rows > 0;

if ($existing_review) {
    echo json_encode(['success' => false, 'message' => 'Vous avez déjà donné votre avis pour ce bouquet']);
    exit();
}

// Insérer l'avis (en attente de validation)
$stmt = $mysqli->prepare("
    INSERT INTO reviews (utilisateur_id, bouquet_id, note, titre, commentaire, approuve) 
    VALUES (?, ?, ?, ?, ?, 0)
");
$stmt->bind_param("iiiss", $user_id, $bouquet_id, $note, $titre, $commentaire);

if ($stmt->execute()) {
    // Mettre à jour les moyennes du bouquet
    $stmt_update = $mysqli->prepare("
        UPDATE bouquets SET 
            moyenne_notes = (SELECT AVG(note) FROM reviews WHERE bouquet_id = ? AND approuve = 1),
            nombre_reviews = (SELECT COUNT(*) FROM reviews WHERE bouquet_id = ? AND approuve = 1)
        WHERE id = ?
    ");
    $stmt_update->bind_param("iii", $bouquet_id, $bouquet_id, $bouquet_id);
    $stmt_update->execute();
    
    echo json_encode(['success' => true, 'message' => 'Votre avis a été soumis pour validation']);
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'envoi de l\'avis']);
}
?>
