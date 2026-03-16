<?php
ob_start();
require_once __DIR__ . '/includes/header.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = clean_input($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $errors[] = "Veuillez remplir tous les champs.";
    } else {
        $stmt = $mysqli->prepare("SELECT id, email, mot_de_passe, nom, prenom, role FROM utilisateurs WHERE email = ? AND actif = 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {
            if (password_verify($password, $user['mot_de_passe'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_nom'] = $user['nom'];
                $_SESSION['user_prenom'] = $user['prenom'];
                $_SESSION['user_role'] = $user['role'];

                redirect('index.php', "Bienvenue, " . $user['prenom'] . " !", "success");
            } else {
                $errors[] = "Identifiants incorrects.";
            }
        } else {
            $errors[] = "Identifiants incorrects.";
        }
    }
}
?>

<main class="auth-page" style="padding: 150px 20px 100px; min-height: 80vh; display: flex; align-items: center; justify-content: center;">
    <div class="contact-card" style="width: 100%; max-width: 450px; background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
        <p class="eyebrow" style="text-align: center;">connexion</p>
        <h2 class="section-title" style="text-align: center; margin-bottom: 30px;">Bon retour chez Flora</h2>

        <?php if (!empty($errors)): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <?php foreach ($errors as $error): ?>
                    <p style="margin: 0;"><?= $error ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="contact-form">
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Email</label>
                <input type="email" name="email" placeholder="votre@email.com" required style="width: 100%;" />
            </div>
            <div style="margin-bottom: 30px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Mot de passe</label>
                <input type="password" name="password" placeholder="••••••••" required style="width: 100%;" />
            </div>
            <button type="submit" class="btn btn-dark full">Se connecter</button>
        </form>

        <p style="text-align: center; margin-top: 25px; color: #666;">
            Pas encore de compte ? <a href="register.php" style="color: #d4a373; text-decoration: none; font-weight: 600;">S'inscrire</a>
        </p>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
