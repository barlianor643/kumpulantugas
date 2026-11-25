/* ===================================================================
   PORTOFOLIO TUGAS — MAIN JAVASCRIPT
   Author: Muhammad Fahrizal Hasbi
   =================================================================== */

document.addEventListener('DOMContentLoaded', () => {
  // ── Hamburger Menu ────────────────────────────────────────────────
  const hamburger = document.querySelector('.hamburger');
  const navLinks  = document.querySelector('.navbar__links');
  const overlay   = document.querySelector('.nav-overlay');

  if (hamburger) {
    hamburger.addEventListener('click', () => {
      hamburger.classList.toggle('active');
      navLinks.classList.toggle('open');
      if (overlay) overlay.classList.toggle('active');

      // Accessibility: toggle aria-expanded
      const expanded = hamburger.getAttribute('aria-expanded') === 'true';
      hamburger.setAttribute('aria-expanded', String(!expanded));
    });
  }

  // Close menu when overlay is clicked
  if (overlay) {
    overlay.addEventListener('click', () => {
      hamburger.classList.remove('active');
      navLinks.classList.remove('open');
      overlay.classList.remove('active');
      hamburger.setAttribute('aria-expanded', 'false');
    });
  }

  // Close menu when a nav link is clicked (mobile)
  document.querySelectorAll('.navbar__link').forEach(link => {
    link.addEventListener('click', () => {
      if (hamburger && window.innerWidth <= 768) {
        hamburger.classList.remove('active');
        navLinks.classList.remove('open');
        if (overlay) overlay.classList.remove('active');
        hamburger.setAttribute('aria-expanded', 'false');
      }
    });
  });

  // ── Scroll Reveal (Intersection Observer) ─────────────────────────
  const revealElements = document.querySelectorAll('.reveal');

  if (revealElements.length > 0 && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target); // animate only once
        }
      });
    }, {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    });

    revealElements.forEach(el => observer.observe(el));
  }

  // ── Smooth scroll for anchor links ────────────────────────────────
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', (e) => {
      const target = document.querySelector(anchor.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  // ── Add slight random rotation to cards on load (subtle effect) ───
  document.querySelectorAll('.folder-card').forEach(card => {
    const baseRotate = parseFloat(getComputedStyle(card).transform === 'none' ? 0 :
      Math.atan2(
        new DOMMatrix(getComputedStyle(card).transform).b,
        new DOMMatrix(getComputedStyle(card).transform).a
      ) * (180 / Math.PI));

    // Keep CSS rotation, just add a subtle wobble on hover
    card.addEventListener('mouseenter', () => {
      card.style.setProperty('--wobble', '1');
    });
    card.addEventListener('mouseleave', () => {
      card.style.setProperty('--wobble', '0');
    });
  });

  // ── Current year auto-update in footer ────────────────────────────
  const yearEl = document.querySelector('[data-year]');
  if (yearEl) {
    yearEl.textContent = new Date().getFullYear();
  }

  // ── Active nav link highlighting ──────────────────────────────────
  const currentPath = window.location.pathname;
  document.querySelectorAll('.navbar__link').forEach(link => {
    const href = link.getAttribute('href');
    if (href && currentPath.includes(href) && href !== '#') {
      link.classList.add('navbar__link--active');
    }
  });

  // ── Keyboard navigation: Escape to close mobile menu ─────────────
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && navLinks && navLinks.classList.contains('open')) {
      hamburger.classList.remove('active');
      navLinks.classList.remove('open');
      if (overlay) overlay.classList.remove('active');
      hamburger.setAttribute('aria-expanded', 'false');
      hamburger.focus();
    }
  });
});
