<?php
// Script de diagnostic et correction pour l'upload d'images

echo "<h2>Diagnostic de l'upload d'images</h2>";

// Vérifier le chemin UPLOAD_DIR
define('UPLOAD_DIR', __DIR__ . '/assets/uploads/');
echo "<p>Chemin UPLOAD_DIR : " . UPLOAD_DIR . "</p>";

// Vérifier si le dossier existe
if (!is_dir(UPLOAD_DIR)) {
    echo "<p style='color: red;'>❌ Le dossier uploads n'existe pas</p>";
    
    // Créer le dossier
    if (mkdir(UPLOAD_DIR, 0777, true)) {
        echo "<p style='color: green;'>✅ Dossier uploads créé avec succès</p>";
    } else {
        echo "<p style='color: red;'>❌ Impossible de créer le dossier uploads</p>";
        echo "<p>Essayez de créer manuellement le dossier : " . UPLOAD_DIR . "</p>";
    }
} else {
    echo "<p style='color: green;'>✅ Le dossier uploads existe</p>";
    
    // Vérifier les permissions
    if (is_writable(UPLOAD_DIR)) {
        echo "<p style='color: green;'>✅ Le dossier est accessible en écriture</p>";
    } else {
        echo "<p style='color: red;'>❌ Le dossier n'est pas accessible en écriture</p>";
        echo "<p>Tentative de correction des permissions...</p>";
        
        if (chmod(UPLOAD_DIR, 0777)) {
            echo "<p style='color: green;'>✅ Permissions corrigées</p>";
        } else {
            echo "<p style='color: red;'>❌ Impossible de corriger les permissions</p>";
            echo "<p>Sous Windows, assurez-vous que le dossier a les permissions appropriées</p>";
        }
    }
}

// Vérifier le contenu du dossier
if (is_dir(UPLOAD_DIR)) {
    $files = scandir(UPLOAD_DIR);
    echo "<p>Fichiers dans le dossier uploads : </p>";
    echo "<ul>";
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            echo "<li>" . htmlspecialchars($file) . "</li>";
        }
    }
    echo "</ul>";
}

// Test d'upload
echo "<h3>Test d'upload</h3>";
if (isset($_FILES['test_image'])) {
    $file = $_FILES['test_image'];
    
    if ($file['error'] === UPLOAD_ERR_OK) {
        $filename = uniqid('test_') . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
        $destination = UPLOAD_DIR . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            echo "<p style='color: green;'>✅ Test d'upload réussi : " . $filename . "</p>";
            echo "<img src='/flower_shop/assets/uploads/" . $filename . "' style='max-width: 200px; border: 1px solid #ccc;'>";
        } else {
            echo "<p style='color: red;'>❌ Test d'upload échoué</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Erreur upload : " . $file['error'] . "</p>";
    }
} else {
    echo "<form method='POST' enctype='multipart/form-data'>";
    echo "<input type='file' name='test_image' accept='image/*'>";
    echo "<button type='submit'>Tester l'upload</button>";
    echo "</form>";
}

// Afficher les informations PHP utiles
echo "<h3>Configuration PHP</h3>";
echo "<p>upload_max_filesize : " . ini_get('upload_max_filesize') . "</p>";
echo "<p>post_max_size : " . ini_get('post_max_size') . "</p>";
echo "<p>max_execution_time : " . ini_get('max_execution_time') . "</p>";
echo "<p>file_uploads : " . (ini_get('file_uploads') ? 'On' : 'Off') . "</p>";
?>
