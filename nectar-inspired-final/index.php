<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Flora Flower Shop</title>
  <meta name="description"
    content="Site vitrine floral élégant inspiré d'un style éditorial premium, réalisé en HTML, CSS, JavaScript et GSAP." />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="style.css" />
</head>

<body>
  <div class="page-grain"></div>
  <div class="hero-blur hero-blur-1"></div>
  <div class="hero-blur hero-blur-2"></div>

  <header class="site-header">
    <a href="#home" class="brand brand-inline">
      <img src="assets/logo.jpg" alt="Flora Flower Shop logo">
      <span>Flora</span>
    </a>

    <nav class="desktop-nav">
      <a href="#collections">Collections</a>
      <a href="#services">Services</a>
      <a href="#story">À propos</a>
      <a href="#gallery">Galerie</a>
      <a href="#contact">Contact</a>
    </nav>

    <a href="dev.php" class="header-cta" id="devis">Demander un devis </a>

    <button class="menu-toggle" aria-label="Ouvrir le menu">
      <span></span>
      <span></span>
    </button>
  </header>

  <div class="mobile-menu">
    <a href="#collections">Collections</a>
    <a href="#services">Services</a>
    <a href="#story">À propos</a>
    <a href="#gallery">Galerie</a>
    <a href="#contact">Contact</a>
  </div>

  <main id="home">
    <section class="hero">
      <div class="hero-copy">
        <p class="eyebrow reveal-up">flower shop · bouquets · events</p>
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
          <a href="#collections" class="btn btn-dark">Découvrir</a>
          <a href="#gallery" class="btn btn-light">Voir la galerie</a>
        </div>
      </div>

      <div class="hero-visual">
        <div class="hero-image hero-main parallax" data-speed="0.18"></div>
        <div class="hero-image hero-card parallax" data-speed="0.1"></div>
        <div class="hero-badge reveal-scale">
          <span>Flora signature</span>
          <strong>Soft pastel bouquet</strong>
        </div>
      </div>

      <div class="scroll-indicator">
        <span>Scroll</span>
        <div class="line"><i></i></div>
      </div>
    </section>

    <section id="collections" class="intro split-section">
      <div class="image-block reveal-mask image-intro"></div>
      <div class="content-block">
        <p class="eyebrow reveal-up">collection signature</p>
        <h2 class="section-title reveal-up">Un univers visuel inspiré des bouquets pastel et de la douceur florale.</h2>
        <p class="section-text reveal-up">
          Le design reprend un style haut de gamme avec beaucoup d’espace, une typographie serif élégante,
          des blocs visuels généreux, des tons rosés et beiges, et des animations GSAP fluides au chargement et au
          scroll.
        </p>
        <a href="#services" class="text-link reveal-up">Explorer les services</a>
      </div>
    </section>

    <section id="services" class="services">
      <div class="section-heading centered">
        <p class="eyebrow reveal-up">services</p>
        <h2 class="section-title reveal-up">Des créations florales pour chaque moment.</h2>
      </div>

      <div class="cards-grid">
        <article class="service-card reveal-card">
          <div class="service-image service-1"></div>
          <h3>Bouquets du quotidien</h3>
          <p>Des bouquets frais et délicats, parfaits pour offrir, décorer un intérieur ou marquer une attention simple
            et élégante.</p>
        </article>
        <article class="service-card reveal-card">
          <div class="service-image service-2"></div>
          <h3>Coffrets & paniers</h3>
          <p>Des compositions dans des paniers, boîtes et supports raffinés, avec une direction visuelle douce et
            premium.</p>
        </article>
        <article class="service-card reveal-card">
          <div class="service-image service-3"></div>
          <h3>Événements sur mesure</h3>
          <p>Mariages, anniversaires, shootings et vitrines avec palettes personnalisées, stylisme floral et mise en
            scène.</p>
        </article>
      </div>
    </section>

    <section class="feature-band">
      <div class="feature-image reveal-mask"></div>
      <div class="feature-copy">
        <p class="eyebrow reveal-up">handcrafted details</p>
        <h2 class="section-title reveal-up">Des compositions qui mélangent texture, légèreté et émotion.</h2>
        <p class="section-text reveal-up">
          Rubans satinés, papiers translucides, formes rondes, palettes poudrées et fleurs aériennes :
          tout est pensé pour un rendu délicat, moderne et photogénique.
        </p>
        <ul class="feature-list reveal-up">
          <li>Palette pastel personnalisée</li>
          <li>Packaging doux et élégant</li>
          <li>Présentations premium pour cadeaux</li>
        </ul>
      </div>
    </section>

    <section id="story" class="story-grid">
      <div class="story-copy">
        <p class="eyebrow reveal-up">our story</p>
        <h2 class="section-title reveal-up">Flora met la fleur au centre d’une expérience visuelle sensible.</h2>
        <p class="section-text reveal-up">
          Le site combine mise en page éditoriale, respiration visuelle, cartes asymétriques et transitions douces.
          Les animations GSAP suivent l’esprit de tes TP : apparition par étapes, superposition des mouvements,
          reveal masks, parallaxe légère et timeline structurée.
        </p>
      </div>

      <div class="story-stack">
        <div class="stack-card story-1 reveal-scale"></div>
        <div class="stack-card story-2 reveal-scale delay"></div>
      </div>
    </section>

    <section class="quote-section">
      <p class="eyebrow reveal-up">philosophie</p>
      <blockquote class="reveal-up">
        “Chaque bouquet doit ressembler à un moment tendre : léger, raffiné, vivant et inoubliable.”
      </blockquote>
    </section>

    <section id="gallery" class="gallery-section">
      <div class="section-heading centered">
        <p class="eyebrow reveal-up">gallery</p>
        <h2 class="section-title reveal-up">Une galerie florale douce, lumineuse et immersive.</h2>
      </div>

      <div class="gallery-grid">
        <div class="gallery-item tall gallery-1 reveal-card"></div>
        <div class="gallery-item gallery-2 reveal-card"></div>
        <div class="gallery-item gallery-3 reveal-card"></div>
        <div class="gallery-item wide gallery-4 reveal-card"></div>
        <div class="gallery-item gallery-5 reveal-card"></div>
        <div class="gallery-item tall gallery-6 reveal-card"></div>
      </div>
    </section>

    <section class="banner-section">
      <div class="banner-card reveal-mask">
        <div class="banner-copy">
          <p class="eyebrow">floral mood</p>
          <h2 class="section-title">Un univers premium pour une boutique moderne.</h2>
          <p class="section-text">
            Ce template peut facilement être transformé en vrai site e-commerce ou vitrine avec pages produits, prix,
            commandes et Instagram feed.
          </p>
        </div>
      </div>
    </section>

    <section id="contact" class="contact-section">
      <div class="contact-side reveal-up">
        <p class="eyebrow">contact</p>
        <h2 class="section-title">Parlons de votre commande florale.</h2>
        <p class="section-text">
          Bouquet cadeau, panier fleuri, mariage ou événement : ce bloc est prêt pour tes vraies informations.
        </p>
      </div>

      <div class="contact-card reveal-scale">
        <form class="contact-form">
          <input type="text" placeholder="Votre nom" />
          <input type="email" placeholder="Votre e-mail" />
          <textarea rows="4" placeholder="Décrivez votre besoin..."></textarea>
          <button type="button" class="btn btn-dark full">Envoyer</button>
        </form>
      </div>
    </section>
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