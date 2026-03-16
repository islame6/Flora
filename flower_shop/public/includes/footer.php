    <footer class="site-footer">
        <div class="footer-brand">
            <img src="/flower_shop/assets/logo.jpg" alt="Flora logo" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover;">
            <div>
                <strong>Flora Flower Shop</strong>
                <p>Boutique florale au style délicat et éditorial.</p>
            </div>
        </div>

        <div class="footer-links">
            <a href="<?= BASE_URL ?>index.php#collections">Collections</a>
            <a href="<?= BASE_URL ?>index.php#services">Services</a>
            <a href="<?= BASE_URL ?>index.php#gallery">Galerie</a>
            <a href="<?= BASE_URL ?>index.php#contact">Contact</a>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2024 Flora Flower Shop. Tous droits réservés.</p>
        </div>
    </footer>

    <!-- GSAP 3 CDN (Modern version) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    
    <!-- Custom Animations -->
    <script src="/flower_shop/script.js"></script>
    
    <!-- Fallback for JavaScript disabled -->
    <noscript>
        <style>
            .reveal-up, .reveal-left, .reveal-right, .reveal-scale, .reveal-card, .reveal-mask {
                opacity: 1 !important;
                transform: none !important;
            }
            .hero-title, .hero-text, .service-card {
                opacity: 1 !important;
                transform: none !important;
            }
            .site-header {
                background: rgba(255,255,255,0.95) !important;
            }
        </style>
    </noscript>
</body>
</html>
