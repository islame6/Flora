<?php
// Script de nettoyage et optimisation des images uploadées

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

echo "<h2>Nettoyage des images uploadées</h2>";

// Récupérer tous les bouquets
$result = $mysqli->query("SELECT id, nom, image FROM bouquets");
$bouquets = $result->fetch_all(MYSQLI_ASSOC);

echo "<h3>Images des bouquets dans la base de données :</h3>";
echo "<table border='1' style='border-collapse: collapse; margin: 20px 0;'>";
echo "<tr><th>ID</th><th>Nom</th><th>Image</th><th>Statut</th></tr>";

foreach ($bouquets as $bouquet) {
    $image_path = UPLOAD_DIR . $bouquet['image'];
    $exists = file_exists($image_path);
    
    echo "<tr>";
    echo "<td>{$bouquet['id']}</td>";
    echo "<td>" . htmlspecialchars($bouquet['nom']) . "</td>";
    echo "<td>" . htmlspecialchars($bouquet['image']) . "</td>";
    echo "<td style='color: " . ($exists ? 'green' : 'red') . ";'>" . ($exists ? '✅ OK' : '❌ Manquant') . "</td>";
    echo "</tr>";
}
echo "</table>";

// Vérifier les fichiers dans le dossier uploads
$upload_files = scandir(UPLOAD_DIR);
echo "<h3>Fichiers dans le dossier uploads :</h3>";
echo "<ul>";
foreach ($upload_files as $file) {
    if ($file !== '.' && $file !== '..' && !is_dir(UPLOAD_DIR . $file)) {
        $size = filesize(UPLOAD_DIR . $file);
        echo "<li>" . htmlspecialchars($file) . " (" . number_format($size/1024, 2) . " KB)</li>";
    }
}
echo "</ul>";

// Détecter les images en double
echo "<h3>Détection des doublons :</h3>";
$image_counts = [];
foreach ($bouquets as $bouquet) {
    if ($bouquet['image']) {
        $image_counts[$bouquet['image']] = ($image_counts[$bouquet['image']] ?? 0) + 1;
    }
}

foreach ($image_counts as $image => $count) {
    if ($count > 1) {
        echo "<p style='color: orange;'>⚠️ Image utilisée $count fois : " . htmlspecialchars($image) . "</p>";
    }
}

// Nettoyer les fichiers orphelins
echo "<h3>Fichiers orphelins (non utilisés) :</h3>";
$used_images = array_column($bouquets, 'image');
$used_images = array_filter($used_images); // retirer les valeurs vides

foreach ($upload_files as $file) {
    if ($file !== '.' && $file !== '..' && !is_dir(UPLOAD_DIR . $file) && $file !== '.htaccess' && $file !== 'test.txt') {
        if (!in_array($file, $used_images)) {
            $size = filesize(UPLOAD_DIR . $file);
            echo "<p style='color: red;'>🗑️ Fichier non utilisé : " . htmlspecialchars($file) . " (" . number_format($size/1024, 2) . " KB)</p>";
            
            // Optionnel : supprimer automatiquement les fichiers orphelins
            // unlink(UPLOAD_DIR . $file);
        }
    }
}

echo "<h3>Statistiques :</h3>";
$total_images = count(array_filter($upload_files, function($file) {
    return $file !== '.' && $file !== '..' && !is_dir(UPLOAD_DIR . $file) && pathinfo($file, PATHINFO_EXTENSION) === 'jpg';
}));
echo "<p>Nombre total d'images : $total_images</p>";
echo "<p>Nombre de bouquets : " . count($bouquets) . "</p>";
echo "<p>Espace utilisé : " . number_format(array_sum(array_map(function($file) use ($upload_files) {
    if ($file !== '.' && $file !== '..' && !is_dir(UPLOAD_DIR . $file) && pathinfo($file, PATHINFO_EXTENSION) === 'jpg') {
        return filesize(UPLOAD_DIR . $file);
    }
    return 0;
}, $upload_files))/1024/1024, 2) . " MB</p>";

echo "<p><a href='admin/dashboard.php'>Retour au dashboard</a></p>";
?>
