gsap.registerPlugin(ScrollTrigger);

const header = document.querySelector('.site-header');
const menuToggle = document.querySelector('.menu-toggle');
const mobileMenu = document.querySelector('.mobile-menu');
const mobileLinks = document.querySelectorAll('.mobile-menu a');

window.addEventListener('scroll', () => {
  header.classList.toggle('scrolled', window.scrollY > 24);
});

menuToggle?.addEventListener('click', () => {
  menuToggle.classList.toggle('active');
  mobileMenu.classList.toggle('open');
});

mobileLinks.forEach((link) => {
  link.addEventListener('click', () => {
    menuToggle.classList.remove('active');
    mobileMenu.classList.remove('open');
  });
});

const introTl = gsap.timeline({ defaults: { ease: 'power3.out' } });
introTl
  .from('.brand-inline', { y: -20, opacity: 0, duration: 0.8 })
  .from('.desktop-nav a, .header-cta, .menu-toggle', {
    y: -14,
    opacity: 0,
    stagger: 0.08,
    duration: 0.45
  }, '-=0.45');

// Only animate hero elements if they exist
if (document.querySelector('.hero-title')) {
  introTl
    .from('.hero-title', { yPercent: 16, opacity: 0, duration: 1.05 }, '-=0.1')
    .from('.hero-text', { y: 30, opacity: 0, duration: 0.9 }, '-=0.7')
    .from('.hero-actions .btn', { y: 22, opacity: 0, stagger: 0.08, duration: 0.7 }, '-=0.65')
    .from('.hero-main', { scale: 1.08, opacity: 0, duration: 1.2 }, '-=0.95')
    .from('.hero-card', { y: 50, rotate: -5, opacity: 0, duration: 1 }, '-=0.8')
    .from('.hero-badge', { scale: 0.9, opacity: 0, duration: 0.75 }, '-=0.55');
}

// Only animate line if it exists
if (document.querySelector('.line i')) {
  gsap.to('.line i', {
    xPercent: 420,
    duration: 1.7,
    ease: 'power1.inOut',
    repeat: -1
  });
}

const revealUpEls = gsap.utils.toArray('.reveal-up');
revealUpEls.forEach((el) => {
  gsap.fromTo(el,
    { y: 40, opacity: 0 },
    {
      y: 0,
      opacity: 1,
      duration: 1,
      ease: 'power3.out',
      scrollTrigger: {
        trigger: el,
        start: 'top 85%'
      }
    }
  );
});

const revealScaleEls = gsap.utils.toArray('.reveal-scale');
revealScaleEls.forEach((el) => {
  gsap.fromTo(el,
    { scale: 0.92, opacity: 0 },
    {
      scale: 1,
      opacity: 1,
      duration: 1,
      ease: 'power3.out',
      scrollTrigger: {
        trigger: el,
        start: 'top 88%'
      }
    }
  );
});

const revealCardEls = gsap.utils.toArray('.reveal-card');
revealCardEls.forEach((el, index) => {
  gsap.fromTo(el,
    { y: 56, opacity: 0 },
    {
      y: 0,
      opacity: 1,
      duration: 0.9,
      delay: (index % 3) * 0.05,
      ease: 'power3.out',
      scrollTrigger: {
        trigger: el,
        start: 'top 88%'
      }
    }
  );
});

const maskEls = gsap.utils.toArray('.reveal-mask');
maskEls.forEach((el) => {
  gsap.fromTo(el,
    { clipPath: 'inset(14% 0 14% 0 round 30px)', opacity: 0 },
    {
      clipPath: 'inset(0% 0 0% 0 round 30px)',
      opacity: 1,
      duration: 1.25,
      ease: 'power3.out',
      scrollTrigger: {
        trigger: el,
        start: 'top 85%'
      }
    }
  );
});

const parallaxEls = gsap.utils.toArray('.parallax');
parallaxEls.forEach((el) => {
  const speed = parseFloat(el.dataset.speed || '0.12');
  gsap.to(el, {
    y: () => window.innerHeight * speed,
    ease: 'none',
    scrollTrigger: {
      trigger: el.closest('section') || el,
      start: 'top bottom',
      end: 'bottom top',
      scrub: true
    }
  });
});

// Only animate story elements if they exist
if (document.querySelector('.story-grid')) {
  const storyTl = gsap.timeline({
    scrollTrigger: {
      trigger: '.story-grid',
      start: 'top 72%'
    }
  });

  storyTl
    .from('.story-copy .section-title', { x: -40, opacity: 0, duration: 0.9, ease: 'power3.out' })
    .from('.story-copy .section-text', { y: 30, opacity: 0, duration: 0.8, ease: 'power3.out' }, '-=0.55')
    .from('.story-1', { y: 50, opacity: 0, duration: 0.9, ease: 'power3.out' }, '-=0.45')
    .from('.story-2', { y: 70, opacity: 0, duration: 0.9, ease: 'power3.out' }, '-=0.6');
}

// Only animate gallery elements if they exist
if (document.querySelector('.gallery-grid')) {
  const galleryTl = gsap.timeline({
    scrollTrigger: {
      trigger: '.gallery-grid',
      start: 'top 75%'
    }
  });

  galleryTl.from('.gallery-item', {
    y: 60,
    opacity: 0,
    duration: 1,
    stagger: 0.08,
    ease: 'power3.out'
  });
}
