/* 
 * Flora Flower Shop - Animations GSAP 1.11.1
 * Dédié à l'amélioration de l'expérience utilisateur (UX)
 * Compatible avec le cahier des charges (PHP + GSAP 1.11.1)
 */

window.onload = function() {
    // 1. Initialisation des sélections
    var header = document.querySelector('.site-header');
    var menuToggle = document.querySelector('.menu-toggle');
    var mobileMenu = document.querySelector('.mobile-menu');
    var mobileLinks = document.querySelectorAll('.mobile-menu a');

    // 2. Gestion du Header au Scroll
    window.addEventListener('scroll', function() {
        if (window.scrollY > 24) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });

    // 3. Menu Mobile (Action Utilisateur)
    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            menuToggle.classList.toggle('active');
            mobileMenu.classList.toggle('open');
            
            // Animation du menu mobile avec TweenMax
            if (mobileMenu.classList.contains('open')) {
                TweenMax.staggerFrom(mobileLinks, 0.5, {
                    x: 20,
                    opacity: 0,
                    ease: Power2.easeOut,
                    delay: 0.2
                }, 0.1);
            }
        });
    }

    mobileLinks.forEach(function(link) {
        link.addEventListener('click', function() {
            menuToggle.classList.remove('active');
            mobileMenu.classList.remove('open');
        });
    });

    // 4. Séquence d'Introduction (TimelineMax)
    var introTl = new TimelineMax();
    
    introTl
        .from('.brand-inline', 0.8, { y: -20, opacity: 0, ease: Power3.easeOut })
        .staggerFrom('.desktop-nav a, .header-cta, .menu-toggle', 0.45, {
            y: -14,
            opacity: 0,
            ease: Power3.easeOut
        }, 0.08, '-=0.45')
        .from('.hero-title', 1.05, { y: 30, opacity: 0, ease: Power3.easeOut }, '-=0.1')
        .from('.hero-text', 0.9, { y: 30, opacity: 0, ease: Power3.easeOut }, '-=0.7')
        .staggerFrom('.hero-actions .btn', 0.7, { y: 22, opacity: 0, ease: Power3.easeOut }, 0.08, '-=0.65')
        .from('.hero-main', 1.2, { scale: 1.08, opacity: 0, ease: Power3.easeOut }, '-=0.95')
        .from('.hero-card', 1, { y: 50, rotation: -5, opacity: 0, ease: Power3.easeOut }, '-=0.8')
        .from('.hero-badge', 0.75, { scale: 0.9, opacity: 0, ease: Power3.easeOut }, '-=0.55');

    // 5. Animation de l'indicateur de scroll (Loop)
    TweenMax.to('.line i', 1.7, {
        x: '420%',
        ease: Power1.easeInOut,
        repeat: -1
    });

    // 6. Révélation au Scroll (Action Simulation de ScrollTrigger pour GSAP 1.11.1)
    // Note: GSAP 1.x n'a pas ScrollTrigger natif, on utilise un simple IntersectionObserver ou un check au scroll
    
    function revealOnScroll() {
        var elements = document.querySelectorAll('.reveal-up, .reveal-scale, .reveal-card, .reveal-mask');
        
        elements.forEach(function(el) {
            var rect = el.getBoundingClientRect();
            var isVisible = (rect.top <= window.innerHeight * 0.85);
            
            if (isVisible && !el.classList.contains('animated')) {
                el.classList.add('animated');
                
                if (el.classList.contains('reveal-up')) {
                    TweenMax.from(el, 1, { y: 40, opacity: 0, ease: Power3.easeOut });
                } else if (el.classList.contains('reveal-scale')) {
                    TweenMax.from(el, 1, { scale: 0.92, opacity: 0, ease: Power3.easeOut });
                } else if (el.classList.contains('reveal-card')) {
                    TweenMax.from(el, 0.9, { y: 56, opacity: 0, ease: Power3.easeOut });
                } else if (el.classList.contains('reveal-mask')) {
                    TweenMax.from(el, 1.25, { 
                        opacity: 0, 
                        ease: Power3.easeOut 
                    });
                    // Le clipPath est géré par CSS pour plus de performance sur GSAP 1.x
                }
            }
        });
    }

    window.addEventListener('scroll', revealOnScroll);
    revealOnScroll(); // Check initial

    // 7. Parallaxe Simple
    window.addEventListener('scroll', function() {
        var parallaxEls = document.querySelectorAll('.parallax');
        parallaxEls.forEach(function(el) {
            var speed = parseFloat(el.getAttribute('data-speed') || '0.12');
            var rect = el.getBoundingClientRect();
            var offset = (window.innerHeight - rect.top) * speed;
            el.style.transform = 'translateY(' + offset + 'px)';
        });
    });
};
