<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$query = "SELECT id, nom, description, prix FROM bouquets LIMIT 5";
$result = $mysqli->query($query);

echo "<h2>Vérification des bouquets dans la base de données</h2>";
echo "<table border='1' style='border-collapse: collapse; margin: 20px 0;'>";
echo "<tr><th>ID</th><th>Nom</th><th>Description</th><th>Prix</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . htmlspecialchars($row['nom']) . "</td>";
    echo "<td>" . htmlspecialchars($row['description']) . "</td>";
    echo "<td>" . $row['prix'] . "</td>";
    echo "</tr>";
}

echo "</table>";
?>
