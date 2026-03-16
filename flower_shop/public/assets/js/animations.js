/**
 * GSAP Animations for Flora Boutique E-commerce
 * Version: GSAP 1.11.1
 * Author: Flora Development Team
 * 
 * Features:
 * - TweenLite/TweenMax for component transitions
 * - CSSPlugin/EasePack for CSS properties and easing
 * - TimelineLite/TimelineMax for orchestration
 * - Stagger animations for multiple elements
 * - User-triggered animations
 * - Non-blocking and reversible animations
 * - Fallback for JavaScript disabled
 */

// Wait for DOM to be ready
document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize all animations
    initHeroAnimations();
    initScrollRevealAnimations();
    initProductCardAnimations();
    initCartAnimations();
    initFormAnimations();
    initNavigationAnimations();
    initUserInteractionAnimations();
    
    console.log('GSAP Animations initialized');
});

/**
 * Hero Section Animations
 * Uses TimelineMax for complex entrance sequence
 */
function initHeroAnimations() {
    // Check if hero elements exist before animating
    var brandElement = document.querySelector('.brand-inline');
    var heroTitle = document.querySelector('.hero-title');
    var heroText = document.querySelector('.hero-text');
    var heroActions = document.querySelector('.hero-actions');
    var heroMain = document.querySelector('.hero-main');
    var heroCard = document.querySelector('.hero-card');
    var heroBadge = document.querySelector('.hero-badge');
    var desktopNav = document.querySelector('.desktop-nav');
    var headerCta = document.querySelector('.header-cta');
    var menuToggle = document.querySelector('.menu-toggle');
    
    // Hero content entrance animation
    var heroTimeline = new TimelineMax({delay: 0.5});
    
    // Only animate elements that exist
    if (brandElement) {
        heroTimeline.from(brandElement, 0.8, {
            opacity: 0,
            y: -20,
            ease: Power3.easeOut
        });
    }
    
    // Animate navigation elements if they exist
    var navElements = [];
    if (desktopNav) navElements.push(desktopNav);
    if (headerCta) navElements.push(headerCta);
    if (menuToggle) navElements.push(menuToggle);
    
    if (navElements.length > 0) {
        heroTimeline.staggerFrom(navElements, 0.45, {
            y: -14,
            opacity: 0,
            ease: Power3.easeOut
        }, 0.08);
    }
    
    if (heroTitle) {
        heroTimeline.from(heroTitle, 1.05, {
            opacity: 0,
            y: 30,
            ease: Power3.easeOut
        });
    }
    
    if (heroText) {
        heroTimeline.from(heroText, 0.9, {
            opacity: 0,
            y: 30,
            ease: Power3.easeOut
        });
    }
    
    if (heroActions) {
        var actionButtons = heroActions.querySelectorAll('.btn');
        if (actionButtons.length > 0) {
            heroTimeline.staggerFrom(actionButtons, 0.7, {
                y: 22,
                opacity: 0,
                ease: Power3.easeOut
            }, 0.08);
        }
    }
    
    if (heroMain) {
        heroTimeline.from(heroMain, 1.2, {
            scale: 1.08,
            opacity: 0,
            ease: Power3.easeOut
        });
    }
    
    if (heroCard) {
        heroTimeline.from(heroCard, 1, {
            y: 50,
            rotation: -5,
            opacity: 0,
            ease: Power3.easeOut
        });
    }
    
    if (heroBadge) {
        heroTimeline.from(heroBadge, 0.75, {
            scale: 0.9,
            opacity: 0,
            ease: Power3.easeOut
        });
    }
    
    // Floating animation for hero elements
    var heroBlur1 = document.querySelector('.hero-blur-1');
    var heroBlur2 = document.querySelector('.hero-blur-2');
    
    if (heroBlur1) {
        TweenMax.to(heroBlur1, 4, {
            y: -20,
            ease: Power1.easeInOut,
            repeat: -1,
            yoyo: true
        });
    }
    
    if (heroBlur2) {
        TweenMax.to(heroBlur2, 5, {
            y: -15,
            ease: Power1.easeInOut,
            repeat: -1,
            yoyo: true
        });
    }
    
    // Scroll indicator animation
    var scrollIndicator = document.querySelector('.line i');
    if (scrollIndicator) {
        TweenMax.to(scrollIndicator, 1.7, {
            x: '420%',
            ease: Power1.easeInOut,
            repeat: -1
        });
    }
}

/**
 * Scroll Reveal Animations
 * Triggers animations when elements enter viewport
 */
function initScrollRevealAnimations() {
    // Configure scroll reveal controller
    var revealController = {
        threshold: 0.2,
        rootMargin: '0px 0px -50px 0px'
    };
    
    // Intersection Observer for scroll animations
    var observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                animateElement(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, revealController);
    
    // Observe all reveal elements
    var revealElements = document.querySelectorAll('.reveal-up, .reveal-left, .reveal-right, .reveal-scale, .reveal-card, .reveal-mask');
    revealElements.forEach(function(el) {
        observer.observe(el);
    });
    
    // Fallback for browsers without Intersection Observer
    if (!window.IntersectionObserver) {
        window.addEventListener('scroll', revealOnScrollFallback);
        revealOnScrollFallback();
    }
}

function revealOnScrollFallback() {
    var elements = document.querySelectorAll('.reveal-up, .reveal-left, .reveal-right, .reveal-scale, .reveal-card, .reveal-mask');
    
    elements.forEach(function(el) {
        var rect = el.getBoundingClientRect();
        var isVisible = (rect.top <= window.innerHeight * 0.85);
        
        if (isVisible && !el.classList.contains('animated')) {
            el.classList.add('animated');
            animateElement(el);
        }
    });
}

function animateElement(element) {
    var animationType = '';
    
    if (element.classList.contains('reveal-up')) {
        animationType = 'up';
    } else if (element.classList.contains('reveal-left')) {
        animationType = 'left';
    } else if (element.classList.contains('reveal-right')) {
        animationType = 'right';
    } else if (element.classList.contains('reveal-scale')) {
        animationType = 'scale';
    } else if (element.classList.contains('reveal-card')) {
        animationType = 'card';
    } else if (element.classList.contains('reveal-mask')) {
        animationType = 'mask';
    }
    
    switch(animationType) {
        case 'up':
            TweenMax.fromTo(element, 1, {
                opacity: 0,
                y: 40
            }, {
                opacity: 1,
                y: 0,
                ease: Power3.easeOut
            });
            break;
            
        case 'left':
            TweenMax.fromTo(element, 0.8, {
                opacity: 0,
                x: -50
            }, {
                opacity: 1,
                x: 0,
                ease: Power2.easeOut
            });
            break;
            
        case 'right':
            TweenMax.fromTo(element, 0.8, {
                opacity: 0,
                x: 50
            }, {
                opacity: 1,
                x: 0,
                ease: Power2.easeOut
            });
            break;
            
        case 'scale':
            TweenMax.fromTo(element, 1, {
                opacity: 0,
                scale: 0.92
            }, {
                opacity: 1,
                scale: 1,
                ease: Power3.easeOut
            });
            break;
            
        case 'card':
            TweenMax.fromTo(element, 0.9, {
                opacity: 0,
                y: 56
            }, {
                opacity: 1,
                y: 0,
                ease: Power3.easeOut
            });
            break;
            
        case 'mask':
            TweenMax.fromTo(element, 1.25, {
                opacity: 0
            }, {
                opacity: 1,
                ease: Power3.easeOut
            });
            break;
    }
}

/**
 * Product Card Animations
 * Stagger animation for product grids
 */
function initProductCardAnimations() {
    var productCards = document.querySelectorAll('.service-card, .product-card');
    
    // Stagger entrance animation for product cards
    if (productCards.length > 0) {
        var productTimeline = new TimelineMax({delay: 0.3});
        
        productTimeline.staggerFromTo(productCards, 0.6, {
            opacity: 0,
            y: 30,
            scale: 0.9
        }, {
            opacity: 1,
            y: 0,
            scale: 1,
            ease: Power2.easeOut
        }, 0.1);
    }
    
    // Hover animations for product cards
    productCards.forEach(function(card) {
        card.addEventListener('mouseenter', function() {
            TweenMax.to(card, 0.3, {
                y: -5,
                scale: 1.02,
                ease: Power2.easeOut
            });
        });
        
        card.addEventListener('mouseleave', function() {
            TweenMax.to(card, 0.3, {
                y: 0,
                scale: 1,
                ease: Power2.easeOut
            });
        });
    });
}

/**
 * Shopping Cart Animations
 * Cart icon animations and item additions
 */
function initCartAnimations() {
    var cartButtons = document.querySelectorAll('form[action*="panier"] button[type="submit"]');
    
    // Cart icon bounce when items are added
    function animateCartIcon() {
        var cartIcon = document.querySelector('.header-icon-btn img[alt="Panier"]');
        var cartCount = document.querySelector('.badge');
        
        if (cartIcon) {
            var bounceTimeline = new TimelineMax();
            
            bounceTimeline
                .to(cartIcon, 0.1, {scale: 1.3})
                .to(cartIcon, 0.1, {scale: 0.9})
                .to(cartIcon, 0.1, {scale: 1.1})
                .to(cartIcon, 0.1, {scale: 1});
            
            // Animate cart count
            if (cartCount) {
                TweenMax.fromTo(cartCount, 0.3, {
                    scale: 0,
                    opacity: 0
                }, {
                    scale: 1,
                    opacity: 1,
                    ease: Back.easeOut.config(1.7)
                });
            }
        }
    }
    
    // Trigger cart animation when add to cart buttons are clicked
    cartButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            animateCartIcon();
            
            // Visual feedback on button
            var originalText = button.textContent;
            button.textContent = 'Ajouté !';
            button.style.background = '#27ae60';
            
            TweenMax.to(button, 0.2, {
                scale: 0.95,
                ease: Power2.easeOut
            });
            
            setTimeout(function() {
                button.textContent = originalText;
                button.style.background = '';
                TweenMax.to(button, 0.2, {
                    scale: 1,
                    ease: Power2.easeOut
                });
            }, 1500);
        });
    });
}

/**
 * Form Animations
 * Input focus animations and validation feedback
 */
function initFormAnimations() {
    var formInputs = document.querySelectorAll('input, textarea, select');
    
    formInputs.forEach(function(input) {
        // Focus animations
        input.addEventListener('focus', function() {
            TweenMax.to(input, 0.3, {
                scale: 1.02,
                borderColor: '#d4a373',
                ease: Power2.easeOut
            });
        });
        
        input.addEventListener('blur', function() {
            TweenMax.to(input, 0.3, {
                scale: 1,
                borderColor: '#ddd',
                ease: Power2.easeOut
            });
        });
        
        // Validation feedback animations
        input.addEventListener('invalid', function() {
            var shakeTimeline = new TimelineMax();
            
            shakeTimeline
                .to(input, 0.1, {x: -5})
                .to(input, 0.1, {x: 5})
                .to(input, 0.1, {x: -5})
                .to(input, 0.1, {x: 5})
                .to(input, 0.1, {x: 0});
            
            input.style.borderColor = '#e74c3c';
        });
    });
    
    // Form submission animation
    var forms = document.querySelectorAll('form');
    forms.forEach(function(form) {
        form.addEventListener('submit', function() {
            var submitButton = form.querySelector('button[type="submit"]');
            if (submitButton) {
                TweenMax.to(submitButton, 0.3, {
                    scale: 0.95,
                    opacity: 0.7,
                    ease: Power2.easeOut
                });
            }
        });
    });
}

/**
 * Navigation Animations
 * Header scroll effects and menu transitions
 */
function initNavigationAnimations() {
    var header = document.querySelector('.site-header');
    var mobileMenu = document.querySelector('.mobile-menu');
    var menuToggle = document.querySelector('.menu-toggle');
    var mobileLinks = document.querySelectorAll('.mobile-menu a');
    
    // Header scroll animation
    var lastScroll = 0;
    window.addEventListener('scroll', function() {
        var currentScroll = window.pageYOffset;
        
        if (currentScroll > 100) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
        
        lastScroll = currentScroll;
    });
    
    // Mobile menu animation
    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', function() {
            var isOpen = mobileMenu.classList.contains('open');
            
            if (isOpen) {
                // Close menu
                TweenMax.to(mobileMenu, 0.3, {
                    right: '-100%',
                    ease: Power2.easeInOut
                });
            } else {
                // Open menu
                TweenMax.to(mobileMenu, 0.3, {
                    right: '0',
                    ease: Power2.easeInOut
                });
                
                // Animate menu links
                TweenMax.staggerFrom(mobileLinks, 0.5, {
                    x: 20,
                    opacity: 0,
                    ease: Power2.easeOut,
                    delay: 0.2
                }, 0.1);
            }
            
            menuToggle.classList.toggle('active');
            mobileMenu.classList.toggle('open');
        });
    }
    
    mobileLinks.forEach(function(link) {
        link.addEventListener('click', function() {
            if (menuToggle) {
                menuToggle.classList.remove('active');
            }
            if (mobileMenu) {
                mobileMenu.classList.remove('open');
            }
        });
    });
}

/**
 * User Interaction Animations
 * Button clicks, wishlist, and other interactive elements
 */
function initUserInteractionAnimations() {
    // Button animations
    var buttons = document.querySelectorAll('.btn');
    buttons.forEach(function(button) {
        button.addEventListener('mouseenter', function() {
            TweenMax.to(button, 0.3, {
                scale: 1.05,
                ease: Power2.easeOut
            });
        });
        
        button.addEventListener('mouseleave', function() {
            TweenMax.to(button, 0.3, {
                scale: 1,
                ease: Power2.easeOut
            });
        });
        
        button.addEventListener('mousedown', function() {
            TweenMax.to(button, 0.1, {
                scale: 0.95,
                ease: Power2.easeOut
            });
        });
        
        button.addEventListener('mouseup', function() {
            TweenMax.to(button, 0.1, {
                scale: 1,
                ease: Power2.easeOut
            });
        });
    });
    
    // Wishlist animations
    var wishlistButtons = document.querySelectorAll('.wishlist-btn, [onclick*="wishlist"]');
    wishlistButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            // Heart animation
            var heart = button.querySelector('span') || button;
            var heartTimeline = new TimelineMax();
            
            heartTimeline
                .to(heart, 0.1, {scale: 1.5})
                .to(heart, 0.1, {scale: 0.8})
                .to(heart, 0.1, {scale: 1.2})
                .to(heart, 0.1, {scale: 1});
            
            // Color change animation
            if (button.classList.contains('active') || button.textContent.includes('💔')) {
                TweenMax.to(button, 0.3, {
                    backgroundColor: '#ff6b6b',
                    ease: Power2.easeOut
                });
            }
        });
    });
    
    // Loading animations
    var loadingElements = document.querySelectorAll('.loading, [data-loading]');
    loadingElements.forEach(function(element) {
        var loadingTimeline = new TimelineMax({repeat: -1});
        
        loadingTimeline
            .to(element, 0.5, {opacity: 0.3})
            .to(element, 0.5, {opacity: 1});
    });
}

/**
 * Parallax Effect
 * Simple parallax for background elements
 */
function initParallaxEffect() {
    window.addEventListener('scroll', function() {
        var parallaxEls = document.querySelectorAll('.parallax');
        parallaxEls.forEach(function(el) {
            var speed = parseFloat(el.getAttribute('data-speed') || '0.12');
            var rect = el.getBoundingClientRect();
            var offset = (window.innerHeight - rect.top) * speed;
            el.style.transform = 'translateY(' + offset + 'px)';
        });
    });
}

// Initialize parallax
initParallaxEffect();

/**
 * Utility Functions
 */
var AnimationUtils = {
    // Fade in element
    fadeIn: function(element, duration, delay) {
        duration = duration || 0.5;
        delay = delay || 0;
        
        return TweenMax.fromTo(element, duration, {
            opacity: 0
        }, {
            opacity: 1,
            ease: Power2.easeOut,
            delay: delay
        });
    },
    
    // Slide in element
    slideIn: function(element, direction, duration, delay) {
        duration = duration || 0.5;
        delay = delay || 0;
        direction = direction || 'up';
        
        var fromVars = {opacity: 0};
        switch(direction) {
            case 'up': fromVars.y = 50; break;
            case 'down': fromVars.y = -50; break;
            case 'left': fromVars.x = 50; break;
            case 'right': fromVars.x = -50; break;
        }
        
        return TweenMax.fromTo(element, duration, fromVars, {
            opacity: 1,
            y: 0,
            x: 0,
            ease: Power2.easeOut,
            delay: delay
        });
    },
    
    // Scale animation
    scaleIn: function(element, duration, delay) {
        duration = duration || 0.5;
        delay = delay || 0;
        
        return TweenMax.fromTo(element, duration, {
            opacity: 0,
            scale: 0
        }, {
            opacity: 1,
            scale: 1,
            ease: Back.easeOut.config(1.7),
            delay: delay
        });
    },
    
    // Stagger animation for multiple elements
    staggerIn: function(elements, duration, stagger) {
        duration = duration || 0.5;
        stagger = stagger || 0.1;
        
        return TweenMax.staggerFromTo(elements, duration, {
            opacity: 0,
            y: 30
        }, {
            opacity: 1,
            y: 0,
            ease: Power2.easeOut
        }, stagger);
    }
};

// Make utilities globally available
window.AnimationUtils = AnimationUtils;

// Ensure animations don't block critical content
// Content remains readable without JavaScript
document.body.classList.add('js-enabled');
