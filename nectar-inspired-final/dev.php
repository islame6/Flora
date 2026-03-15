<?php
// --- INCLUSION PHPMailer ---
require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// --- CONFIGURATION BDD ---
$host = 'localhost';
$dbname = 'devis';
$user = 'root';
$pass = '';

$status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // 1. Connexion BDD
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // 2. Préparation des variables
        $nom = $_POST['nom'] ?? '';
        $prenom = $_POST['prenom'] ?? '';
        $email = $_POST['email'] ?? '';
        $tel = $_POST['tel'] ?? '';
        $adresse = $_POST['adresse'] ?? '';
        $date_liv = $_POST['date_livraison'] ?? '';
        $produit = $_POST['product'] ?? '';
        $desc = $_POST['description'] ?? '';
        $qty = $_POST['quantity'] ?? 1;
        $prix = $_POST['price-range'] ?? '';
        $livraison = $_POST['livraison'] ?? 'Standard';
        $paiement = $_POST['payment'] ?? '';

        // 3. Insertion BDD
        $sql = "INSERT INTO commandes (nom, prenom, email, telephone, adresse, date_livraison, produit_type, description_produit, quantite, marge_prix, methode_livraison, methode_paiement) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $prenom, $email, $tel, $adresse, $date_liv, $produit, $desc, $qty, $prix, $livraison, $paiement]);

        // 4. Envoi Email
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'tetehedemstephane42@gmail.com'; // ici on inserer le email
        $mail->Password = 'hxqn qwro cove znhx'; // Ton code d'application
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->CharSet = 'UTF-8';

        $mail->setFrom('tetehedemstephane42@gmail.com', 'Nectar Inspired');
        $mail->addAddress('tetehedemstephane42@gmail.com');

        $mail->isHTML(true);
        $mail->Subject = "Nouveau Devis : $nom $prenom";

        $mail->Body = "
            <h2>Détails du Devis</h2>
            <p><strong>Client :</strong> $nom $prenom</p>
            <p><strong>Email :</strong> $email | <strong>Tel :</strong> $tel</p>
            <p><strong>Produit :</strong> $produit (Quantité : $qty)</p>
            <p><strong>Description :</strong> $desc</p>
            <p><strong>Livraison :</strong> $livraison le $date_liv à $adresse</p>
            <p><strong>Paiement :</strong> $paiement</p>
        ";

        $mail->send();
        $status = "<div style='padding:20px; background:#d4edda; color:#155724; border-radius:8px; margin:20px 0;'>Succès ! Votre devis a été enregistré et envoyé.</div>";

    } catch (Exception $e) {
        $status = "<div style='padding:20px; background:#f8d7da; color:#721c24; border-radius:8px; margin:20px 0;'>Erreur : {$mail->ErrorInfo}</div>";
    } catch (PDOException $e) {
        $status = "<div style='padding:20px; background:#f8d7da; color:#721c24; border-radius:8px; margin:20px 0;'>Erreur BDD : " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Devis Fleurs</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="devis.css" />
    <link rel="stylesheet" href="style.css">
</head>

<body class="checkout-body">


    <header class="site-header">
        <a href="index.php" class="brand brand-inline">
            <img src="assets/logo.jpg" alt="Flora Flower Shop logo">
            <span>Flora</span>
        </a>

        <nav class="desktop-nav">
            <a href="index.php">Collections</a>
            <a href="index.php">Services</a>
            <a href="index.php">À propos</a>
            <a href="index.php">Galerie</a>
            <a href="index.php">Contact</a>
        </nav>

        <a href="dev.php" class="header-cta" id="devis">Demander un devis </a>

        <button class="menu-toggle" aria-label="Ouvrir le menu">
            <span></span>
            <span></span>
        </button>
    </header>

    <div class="mobile-menu">
        <a href="index.html">Collections</a>
        <a href="index.html">Services</a>
        <a href="index.html">À propos</a>
        <a href="index.html">Galerie</a>
        <a href="devis.html">Contact</a>
    </div>


    <main id="home">
        <div class="checkout-page">

            <form class="checkout-form" id="checkoutForm" method="POST" action="">
                <h1 class="checkout-title">Devis de commande de fleurs</h1>

                <div class="checkout-section">
                    <div class="checkout-grid two-cols">
                        <input type="text" name="nom" placeholder="Nom*" required />
                        <input type="text" name="prenom" placeholder="Prenom*" required />
                        <input type="email" name="email" placeholder="Email*" required />
                        <input type="tel" name="tel" placeholder="Téléphone*" required />
                        <input type="text" name="adresse" placeholder="Adresse*" required>
                        <input type="date" name="date_livraison" required>
                    </div>
                </div>

                <div class="product-order">
                    <div class="order-form">
                        <div class="form-group">
                            <label>Produit</label>
                            <select name="product" required>
                                <option value="Bouquet de roses">Bouquet de roses</option>
                                <option value="Bouquet mixte">Bouquet mixte</option>
                                <option>Bouquet de tulipes</option>
                                <option>Bouquet de lys</option>
                                <option>Bouquet mixte</option>
                                <option>Composition florale</option>
                                <option>Boîte de fleurs</option>
                                <option>Fleurs séchées</option>
                                <option>Couronne florale</option>
                                <option>Décoration florale événement</option>
                                <option>Plante décorative</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Quantité</label>
                            <input type="number" name="quantity" min="1" value="1">
                        </div>
                        <div class="form-group">
                            <label>Budget</label>
                            <select name="price-range">
                                <option value="200">100 - 500 DH</option>
                                <option value="800">600 - 1000 DH</option>
                                <option value="2500">1000 - 5000 DH</option>
                                <option value="7000">5000 - 10000 DH</option>
                                <option value="10000">+10000 DH</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="checkout-section">
                    <h2>Livraison</h2>
                    <label><input type="radio" name="livraison" value="Standard" checked> Standard</label>
                    <label><input type="radio" name="livraison" value="Express"> Express</label>
                </div>

                <div class="checkout-section">
                    <h2>Paiement</h2>
                    <label><input type="radio" name="payment" value="En ligne" checked> En ligne</label>
                    <label><input type="radio" name="payment" value="A la livraison"> À la livraison</label>
                </div>

                <div class="footerform">
                    <button type="submit" class="purchase-btn">Envoyer le devis</button>
                </div>
            </form>
        </div>

    </main>


    <footer class="site-footer">
        <div class="footer-brand">
            <img src="assets/logo.jpg" alt="Flora logo">
            <div>
                <strong>Flora Flower Shop</strong>
                <p>Boutique florale au style délicat et éditorial.</p>
            </div>
        </div>

        <div class="footer-links">
            <a href="#collections">Collections</a>
            <a href="#services">Services</a>
            <a href="#gallery">Galerie</a>
            <a href="#contact">Contact</a>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <script src="script.js"></script>
</body>


</html>