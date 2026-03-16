<?php
ob_start();
require_once __DIR__ . '/includes/header.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = clean_input($_POST['nom']);
    $prenom = clean_input($_POST['prenom']);
    $email = clean_input($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($nom) || empty($prenom) || empty($email) || empty($password) || empty($confirm_password)) {
        $errors[] = "Veuillez remplir tous les champs.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email invalide.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Le mot de passe doit faire au moins 6 caractères.";
    } elseif ($password !== $confirm_password) {
        $errors[] = "Les mots de passe ne correspondent pas.";
    } else {
        $stmt = $mysqli->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $errors[] = "Cet email est déjà utilisé.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role = 'ROLE_USER';
            
            $stmt = $mysqli->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $nom, $prenom, $email, $hashed_password, $role);
            
            if ($stmt->execute()) {
                redirect('login.php', "Inscription réussie ! Vous pouvez maintenant vous connecter.", "success");
            } else {
                $errors[] = "Une erreur est survenue lors de l'inscription.";
            }
        }
    }
}
?>

<main class="auth-page" style="padding: 150px 20px 100px; min-height: 80vh; display: flex; align-items: center; justify-content: center;">
    <div class="contact-card" style="width: 100%; max-width: 500px; background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
        <p class="eyebrow" style="text-align: center;">inscription</p>
        <h2 class="section-title" style="text-align: center; margin-bottom: 30px;">Rejoindre l'univers Flora</h2>

        <?php if (!empty($errors)): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <?php foreach ($errors as $error): ?>
                    <p style="margin: 0;"><?= $error ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="contact-form">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Nom</label>
                    <input type="text" name="nom" value="<?= isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : '' ?>" required style="width: 100%;" />
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Prénom</label>
                    <input type="text" name="prenom" value="<?= isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : '' ?>" required style="width: 100%;" />
                </div>
            </div>
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Email</label>
                <input type="email" name="email" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" required style="width: 100%;" />
            </div>
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Mot de passe</label>
                <input type="password" name="password" required style="width: 100%;" />
            </div>
            <div style="margin-bottom: 30px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Confirmer le mot de passe</label>
                <input type="password" name="confirm_password" required style="width: 100%;" />
            </div>
            <button type="submit" class="btn btn-dark full">S'inscrire</button>
        </form>

        <p style="text-align: center; margin-top: 25px; color: #666;">
            Déjà un compte ? <a href="login.php" style="color: #d4a373; text-decoration: none; font-weight: 600;">Se connecter</a>
        </p>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
