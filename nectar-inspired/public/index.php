<?php
require_once __DIR__ . '/includes/header.php';
?>

<main id="home">
    <section class="hero">
        <div class="hero-copy">
            <p class="eyebrow reveal-up">boutique florale · bouquets · événements</p>
            <h1 class="hero-title reveal-up">
                Des fleurs douces,<br>
                élégantes et pensées<br>
                comme un éditorial.
            </h1>
            <p class="hero-text reveal-up">
                Flora imagine des compositions florales délicates pour les cadeaux, les événements,
                les vitrines et les instants précieux, avec une identité visuelle féminine, lumineuse et raffinée.
            </p>
            <div class="hero-actions reveal-up">
                <a href="bouquets.php" class="btn btn-dark">Découvrir</a>
                <a href="#gallery" class="btn btn-light">Voir la galerie</a>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-image hero-main parallax" data-speed="0.18" style="background-image: url('../assets/hero-main.jpg')"></div>
            <div class="hero-image hero-card parallax" data-speed="0.1" style="background-image: url('../assets/hero-card.jpg')"></div>
            <div class="hero-badge reveal-scale">
                <span>Signature Flora</span>
                <strong>Bouquet Pastel Doux</strong>
            </div>
        </div>

        <div class="scroll-indicator">
            <span>Défiler</span>
            <div class="line"><i></i></div>
        </div>
    </section>

    <section id="collections" class="intro split-section">
        <div class="image-block reveal-mask image-intro" style="background-image: url('../assets/story-1.jpg')"></div>
        <div class="content-block">
            <p class="eyebrow reveal-up">collection signature</p>
            <h2 class="section-title reveal-up">Un univers visuel inspiré des bouquets pastel et de la douceur florale.</h2>
            <p class="section-text reveal-up">
                Le design reprend un style haut de gamme avec beaucoup d’espace, une typographie serif élégante,
                des blocs visuels généreux, des tons rosés et beiges, et des animations fluides au chargement et au scroll.
            </p>
            <a href="bouquets.php" class="text-link reveal-up">Explorer nos bouquets</a>
        </div>
    </section>

    <section id="services" class="services">
        <div class="section-heading centered">
            <p class="eyebrow reveal-up">services</p>
            <h2 class="section-title reveal-up">Des créations florales pour chaque moment.</h2>
        </div>

        <div class="cards-grid">
            <article class="service-card reveal-card">
                <div class="service-image service-1" style="background-image: url('../assets/service-1.jpg')"></div>
                <h3>Bouquets du quotidien</h3>
                <p>Des bouquets frais et délicats, parfaits pour offrir, décorer un intérieur ou marquer une attention simple et élégante.</p>
            </article>
            <article class="service-card reveal-card">
                <div class="service-image service-2" style="background-image: url('../assets/service-2.jpg')"></div>
                <h3>Coffrets & paniers</h3>
                <p>Des compositions dans des paniers, boîtes et supports raffinés, avec une direction visuelle douce et premium.</p>
            </article>
            <article class="service-card reveal-card">
                <div class="service-image service-3" style="background-image: url('../assets/service-3.jpg')"></div>
                <h3>Événements sur mesure</h3>
                <p>Mariages, anniversaires, shootings et vitrines avec palettes personnalisées, stylisme floral et mise en scène.</p>
            </article>
        </div>
    </section>

    <section id="gallery" class="gallery-section">
        <div class="section-heading centered">
            <p class="eyebrow reveal-up">galerie</p>
            <h2 class="section-title reveal-up">Une galerie florale douce, lumineuse et immersive.</h2>
        </div>

        <div class="gallery-grid">
            <div class="gallery-item tall gallery-1 reveal-card" style="background-image: url('../assets/gallery-1.jpg')"></div>
            <div class="gallery-item gallery-2 reveal-card" style="background-image: url('../assets/gallery-2.jpg')"></div>
            <div class="gallery-item gallery-3 reveal-card" style="background-image: url('../assets/gallery-3.jpg')"></div>
            <div class="gallery-item wide gallery-4 reveal-card" style="background-image: url('../assets/gallery-4.jpg')"></div>
            <div class="gallery-item gallery-5 reveal-card" style="background-image: url('../assets/gallery-5.webp')"></div>
            <div class="gallery-item tall gallery-6 reveal-card" style="background-image: url('../assets/gallery-6.jpg')"></div>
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
