<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/functions.php';

// Récupération des bouquets depuis la base de données
$query = "SELECT * FROM bouquets WHERE actif = 1 AND stock > 0 ORDER BY date_creation DESC";
$result = $mysqli->query($query);
$bouquets = $result->fetch_all(MYSQLI_ASSOC);
?>

<main id="home">
    <section class="hero">
        <div class="hero-copy">
            <p class="eyebrow reveal-up">boutique florale · bouquets · événements</p>
            <h1 class="hero-title reveal-up" style="font-size: clamp(2.5rem, 5vw, 4rem); translate: none; rotate: none; scale: none; opacity: 1; transform: translate(0px, 0px);">
                Des fleurs douces,<br>
                élégantes et pensées<br>
                comme un éditorial.
            </h1>
            <p class="hero-text reveal-up">
                Flora imagine des compositions florales délicates pour les cadeaux, les événements,
                les vitrines et les instants précieux, avec une identité visuelle féminine, lumineuse et raffinée.
            </p>
            <div class="hero-actions reveal-up">
                <a href="bouquets-upgrade.php" class="btn btn-dark">Découvrir</a>
                <a href="#gallery" class="btn btn-light">Voir la galerie</a>
            </div>
        </div>

        <div class="hero-visual">
            <?php 
                $hero_main_path = 'hero-main.jpg';
                $hero_card_path = 'hero-card.jpg';
                
                $full_upload_main = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/uploads/' . $hero_main_path;
                $full_assets_main = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/' . $hero_main_path;
                $hero_main_src = file_exists($full_upload_main) ? '/flower_shop/assets/uploads/' . $hero_main_path : (file_exists($full_assets_main) ? '/flower_shop/assets/' . $hero_main_path : '/flower_shop/assets/service-1.jpg');

                $full_upload_card = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/uploads/' . $hero_card_path;
                $full_assets_card = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/' . $hero_card_path;
                $hero_card_src = file_exists($full_upload_card) ? '/flower_shop/assets/uploads/' . $hero_card_path : (file_exists($full_assets_card) ? '/flower_shop/assets/' . $hero_card_path : '/flower_shop/assets/service-1.jpg');
            ?>
            <div class="hero-image hero-main parallax" data-speed="0.18" style="background-image: url('<?= $hero_main_src ?>')"></div>
            <div class="hero-image hero-card parallax" data-speed="0.1" style="background-image: url('<?= $hero_card_src ?>')"></div>
            <div class="hero-badge reveal-scale">
                <span>Signature Flora</span>
                <strong>Bouquet Pastel Doux</strong>
            </div>
        </div>

        </section>

    <section id="collections" class="intro split-section">
        <?php 
            $story_image_path = 'story-1.jpg';
            $story_full_upload_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/uploads/' . $story_image_path;
            $story_full_assets_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/' . $story_image_path;
            
            if (file_exists($story_full_upload_path)) {
                $story_image_src = '/flower_shop/assets/uploads/' . $story_image_path;
            } elseif (file_exists($story_full_assets_path)) {
                $story_image_src = '/flower_shop/assets/' . $story_image_path;
            } else {
                $story_image_src = '/flower_shop/assets/service-1.jpg';
            }
        ?>
        <div class="image-block reveal-mask image-intro" style="background-image: url('<?= $story_image_src ?>')"></div>
        <div class="content-block">
            <p class="eyebrow reveal-up">collection signature</p>
            <h2 class="section-title reveal-up">Un univers visuel inspiré des bouquets pastel et de la douceur florale.</h2>
            <p class="section-text reveal-up">
                Le design reprend un style haut de gamme avec beaucoup d’espace, une typographie serif élégante,
                des blocs visuels généreux, des tons rosés et beiges, et des animations fluides au chargement et au scroll.
            </p>
            <a href="bouquets-upgrade.php" class="text-link reveal-up">Explorer nos bouquets</a>
        </div>
    </section>

    <section id="services" class="services">
        <div class="section-heading centered reveal-up">
            <p class="eyebrow">notre collection</p>
            <h2 class="section-title">Choisissez votre bouquet idéal</h2>
            <p class="section-text">
                Des compositions artisanales créées avec passion pour embellir vos moments précieux.
            </p>
        </div>

        <div class="cards-grid">
            <?php foreach ($bouquets as $bouquet): ?>
                <article class="service-card reveal-card">
                    <?php 
                        $image_path = $bouquet['image'] ?: 'service-1.jpg';
                        $full_upload_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/uploads/' . $image_path;
                        $full_assets_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/' . $image_path;
                        
                        if (!empty($bouquet['image']) && file_exists($full_upload_path)) {
                            $image_src = '/flower_shop/assets/uploads/' . $image_path;
                        } elseif (file_exists($full_assets_path)) {
                            $image_src = '/flower_shop/assets/' . $image_path;
                        } else {
                            $image_src = '/flower_shop/assets/service-1.jpg';
                        }
                    ?>
                    <div class="service-image" style="background-image: url('<?= $image_src ?>');"></div>
                    <div class="service-content">
                        <h3><?= htmlspecialchars($bouquet['nom']) ?></h3>
                        <div class="service-price">
                            <?= format_price($bouquet['prix']) ?>
                        </div>
                        <p class="service-description"><?= htmlspecialchars($bouquet['description']) ?></p>
                        
                        <form action="panier-ajouter.php" method="POST">
                            <input type="hidden" name="bouquet_id" value="<?= $bouquet['id'] ?>">
                            <button type="submit" class="btn btn-dark">Ajouter au panier</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="gallery" class="gallery-section">
        <div class="section-heading centered">
            <p class="eyebrow reveal-up">galerie</p>
            <h2 class="section-title reveal-up">Une galerie florale douce, lumineuse et immersive.</h2>
        </div>

        <div class="gallery-grid">
            <?php
            $gallery_items = [
                ['class' => 'tall gallery-1', 'img' => 'gallery-1.jpg'],
                ['class' => 'gallery-2', 'img' => 'gallery-2.jpg'],
                ['class' => 'gallery-3', 'img' => 'gallery-3.jpg'],
                ['class' => 'wide gallery-4', 'img' => 'gallery-4.jpg'],
                ['class' => 'gallery-5', 'img' => 'gallery-5.webp'],
                ['class' => 'tall gallery-6', 'img' => 'gallery-6.jpg']
            ];

            foreach ($gallery_items as $item):
                $img_path = $item['img'];
                $full_upload_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/uploads/' . $img_path;
                $full_assets_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/' . $img_path;
                
                if (file_exists($full_upload_path)) {
                    $img_src = '/flower_shop/assets/uploads/' . $img_path;
                } elseif (file_exists($full_assets_path)) {
                    $img_src = '/flower_shop/assets/' . $img_path;
                } else {
                    $img_src = '/flower_shop/assets/service-1.jpg';
                }
            ?>
                <div class="gallery-item <?= $item['class'] ?> reveal-card" style="background-image: url('<?= $img_src ?>')"></div>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="contact" class="contact-section">
        <div class="contact-side reveal-up">
            <p class="eyebrow">contact</p>
            <h2 class="section-title">Parlons de votre commande florale.</h2>
            <p class="section-text">
                Bouquet cadeau, panier fleuri, mariage ou événement : nous sommes à votre écoute.
            </p>
        </div>

        <div class="contact-card reveal-scale">
            <form class="contact-form" action="contact-process.php" method="POST">
                <input type="text" name="nom" placeholder="Votre nom" required />
                <input type="email" name="email" placeholder="Votre e-mail" required />
                <textarea name="message" rows="4" placeholder="Décrivez votre besoin..." required></textarea>
                <button type="submit" class="btn btn-dark full">Envoyer</button>
            </form>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
