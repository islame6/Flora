<?php
require_once __DIR__ . '/config.php';

/**
 * Nettoyage des données d'entrée
 */
function clean_input($data) {
    global $mysqli;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Vérifie si l'utilisateur est connecté
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Vérifie si l'utilisateur est admin
 */
function is_admin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'ROLE_ADMIN';
}

/**
 * Redirection avec message flash
 */
function redirect($url, $message = null, $type = 'info') {
    if ($message) {
        $_SESSION['flash'] = [
            'message' => $message,
            'type' => $type
        ];
    }
    
    // Ensure URL is absolute to prevent header issues
    if (!preg_match('/^https?:\/\//', $url) && !str_starts_with($url, '/')) {
        $url = BASE_URL . $url;
    }
    
    header("Location: " . $url);
    exit();
}

/**
 * Récupère le message flash s'il existe
 */
function get_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Formate le prix en Euro
 */
function format_price($price) {
    return number_format($price, 2, ',', ' ') . ' €';
}

/**
 * Sécurise l'upload d'image
 */
function upload_image($file) {
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];
    $max_size = 2 * 1024 * 1024; // 2MB

    $filename = $file['name'];
    $tmp_name = $file['tmp_name'];
    $size = $file['size'];
    $error = $file['error'];

    if ($error !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => "Erreur lors de l'upload."];
    }

    if ($size > $max_size) {
        return ['success' => false, 'message' => "Le fichier est trop volumineux (max 2Mo)."];
    }

    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_extensions)) {
        return ['success' => false, 'message' => "Format non autorisé (JPG, PNG, WEBP uniquement)."];
    }

    $new_filename = uniqid('bouquet_') . '.' . $ext;
    $destination = UPLOAD_DIR . $new_filename;

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0777, true);
    }

    if (move_uploaded_file($tmp_name, $destination)) {
        return ['success' => true, 'filename' => $new_filename];
    }

    return ['success' => false, 'message' => "Échec du déplacement du fichier."];
}
?>
