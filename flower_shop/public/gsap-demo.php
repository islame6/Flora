<?php
/**
 * GSAP Animation Demo Page
 * Demonstrates all animation features implemented across the site
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';
?>

<main style="padding: 150px 20px 100px;">
    <div style="max-width: 1200px; margin: 0 auto;">
        
        <div class="section-heading centered reveal-up">
            <p class="eyebrow">démonstration</p>
            <h2 class="section-title">GSAP Animations Showcase</h2>
            <p class="section-text">
                Découvrez toutes les animations GSAP 1.11.1 implémentées sur Flora Boutique
            </p>
        </div>

        <!-- Hero Animation Demo -->
        <section style="margin-bottom: 80px;">
            <h3 class="reveal-up">🎬 Hero Sequence Animation</h3>
            <div class="demo-section reveal-card" style="background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <div class="demo-hero">
                    <div class="brand-inline reveal-up" style="font-size: 2rem; margin-bottom: 20px;">🌸 Flora Demo</div>
                    <div class="demo-nav reveal-up" style="display: flex; gap: 20px; margin-bottom: 30px;">
                        <span class="demo-link">Accueil</span>
                        <span class="demo-link">Bouquets</span>
                        <span class="demo-link">Contact</span>
                    </div>
                    <h1 class="hero-title reveal-up" style="font-size: 3rem; margin-bottom: 20px;">Animation Hero</h1>
                    <p class="hero-text reveal-up" style="font-size: 1.2rem; margin-bottom: 30px;">Séquence d'entrée complexe avec TimelineMax</p>
                    <div class="hero-actions reveal-up">
                        <button class="btn btn-dark" onclick="AnimationUtils.fadeIn(this)">Demo Button</button>
                        <button class="btn btn-light" onclick="AnimationUtils.scaleIn(this)">Scale Demo</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Scroll Reveal Demo -->
        <section style="margin-bottom: 80px;">
            <h3 class="reveal-up">📜 Scroll Reveal Animations</h3>
            <div class="demo-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
                <div class="demo-card reveal-up" style="background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 15px;">⬆️</div>
                    <h4>Reveal Up</h4>
                    <p>Animation de bas en haut au scroll</p>
                </div>
                <div class="demo-card reveal-left" style="background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 15px;">⬅️</div>
                    <h4>Reveal Left</h4>
                    <p>Animation de gauche à droite</p>
                </div>
                <div class="demo-card reveal-right" style="background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 15px;">➡️</div>
                    <h4>Reveal Right</h4>
                    <p>Animation de droite à gauche</p>
                </div>
                <div class="demo-card reveal-scale" style="background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 15px;">🔄</div>
                    <h4>Reveal Scale</h4>
                    <p>Animation de mise à l'échelle</p>
                </div>
            </div>
        </section>

        <!-- Stagger Animation Demo -->
        <section style="margin-bottom: 80px;">
            <h3 class="reveal-up">⚡ Stagger Animations</h3>
            <div class="stagger-demo reveal-card" style="background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <div class="stagger-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(100px, 1fr)); gap: 15px;">
                    <?php for($i = 1; $i <= 12; $i++): ?>
                        <div class="stagger-item" style="background: linear-gradient(135deg, #d4a373, #f5e6d3); color: white; padding: 20px; border-radius: 10px; text-align: center; font-weight: 600;">
                            <?= $i ?>
                        </div>
                    <?php endfor; ?>
                </div>
                <button class="btn btn-dark" style="margin-top: 30px;" onclick="animateStaggerDemo()">Replay Stagger</button>
            </div>
        </section>

        <!-- Form Animation Demo -->
        <section style="margin-bottom: 80px;">
            <h3 class="reveal-up">📝 Form Animations</h3>
            <div class="demo-form reveal-card" style="background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <form onsubmit="event.preventDefault(); showFormSuccess();">
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Nom</label>
                        <input type="text" placeholder="Entrez votre nom" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                    </div>
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Email</label>
                        <input type="email" placeholder="Entrez votre email" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                    </div>
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Message</label>
                        <textarea placeholder="Votre message" rows="4" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;"></textarea>
                    </div>
                    <button type="submit" class="btn btn-dark">Envoyer la démo</button>
                </form>
                <div id="form-success" style="display: none; margin-top: 20px; padding: 15px; background: #d4edda; color: #155724; border-radius: 8px;">
                    ✅ Animation de succès !
                </div>
            </div>
        </section>

        <!-- Interactive Elements Demo -->
        <section style="margin-bottom: 80px;">
            <h3 class="reveal-up">🎯 Interactive Elements</h3>
            <div class="interactive-demo reveal-card" style="background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                    <button class="btn btn-dark" onclick="animateCartDemo()">🛒 Cart Demo</button>
                    <button class="btn btn-light" onclick="animateWishlistDemo()">❤️ Wishlist Demo</button>
                    <button class="btn btn-dark" onclick="animateLoadingDemo()">⏳ Loading Demo</button>
                    <button class="btn btn-light" onclick="animateShakeDemo()">🫨 Shake Demo</button>
                </div>
                <div id="cart-demo" style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px; display: none;">
                    🛒 Article ajouté au panier !
                </div>
                <div id="wishlist-demo" style="margin-top: 20px; padding: 15px; background: #ffe0e0; border-radius: 8px; display: none;">
                    ❤️ Ajouté à votre wishlist !
                </div>
                <div id="loading-demo" style="margin-top: 20px; padding: 15px; background: #e3f2fd; border-radius: 8px; display: none;">
                    ⏳ Chargement en cours...
                </div>
            </div>
        </section>

        <!-- Performance Stats -->
        <section style="margin-bottom: 80px;">
            <h3 class="reveal-up">📊 Performance Metrics</h3>
            <div class="stats-demo reveal-card" style="background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; text-align: center;">
                    <div>
                        <div style="font-size: 2rem; font-weight: 700; color: #d4a373;">60fps</div>
                        <p>Target frame rate</p>
                    </div>
                    <div>
                        <div style="font-size: 2rem; font-weight: 700; color: #d4a373;">1.11.1</div>
                        <p>GSAP Version</p>
                    </div>
                    <div>
                        <div style="font-size: 2rem; font-weight: 700; color: #d4a373;">100%</div>
                        <p>Hardware Accelerated</p>
                    </div>
                    <div>
                        <div style="font-size: 2rem; font-weight: 700; color: #d4a373;">A+</div>
                        <p>Accessibility Grade</p>
                    </div>
                </div>
            </div>
        </section>

    </div>
</main>

<script>
// Demo-specific animations
function animateStaggerDemo() {
    var items = document.querySelectorAll('.stagger-item');
    AnimationUtils.staggerIn(items, 0.3, 0.05);
}

function showFormSuccess() {
    var successDiv = document.getElementById('form-success');
    successDiv.style.display = 'block';
    AnimationUtils.fadeIn(successDiv);
}

function animateCartDemo() {
    var demo = document.getElementById('cart-demo');
    demo.style.display = 'block';
    AnimationUtils.slideIn(demo, 'up');
    
    // Hide after 3 seconds
    setTimeout(() => {
        demo.style.display = 'none';
    }, 3000);
}

function animateWishlistDemo() {
    var demo = document.getElementById('wishlist-demo');
    demo.style.display = 'block';
    AnimationUtils.scaleIn(demo);
    
    // Hide after 3 seconds
    setTimeout(() => {
        demo.style.display = 'none';
    }, 3000);
}

function animateLoadingDemo() {
    var demo = document.getElementById('loading-demo');
    demo.style.display = 'block';
    AnimationUtils.fadeIn(demo);
    
    // Add pulsing effect
    var timeline = new TimelineMax({repeat: 3});
    timeline.to(demo, 0.5, {opacity: 0.3})
            .to(demo, 0.5, {opacity: 1});
    
    // Hide after animation
    setTimeout(() => {
        demo.style.display = 'none';
    }, 3000);
}

function animateShakeDemo() {
    var button = event.target;
    var timeline = new TimelineMax();
    
    timeline.to(button, 0.1, {x: -5})
           .to(button, 0.1, {x: 5})
           .to(button, 0.1, {x: -5})
           .to(button, 0.1, {x: 5})
           .to(button, 0.1, {x: 0});
}

// Initialize stagger animation on page load
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(() => {
        animateStaggerDemo();
    }, 1000);
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
