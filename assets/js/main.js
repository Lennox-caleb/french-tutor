/* ============================================================
   FRENCH TUTOR  Main JavaScript
   ============================================================ */

(function () {
  'use strict';

  /*  Header scroll behaviour  */
  const header = document.getElementById('site-header');

  function updateHeader() {
    if (!header) return;
    // Amber navbar: always solid — just add 'scrolled' for the slightly deeper shadow
    if (window.scrollY > 60) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  }

  window.addEventListener('scroll', updateHeader, { passive: true });
  updateHeader();

  /*  Mobile nav  */
  const hamburger = document.getElementById('hamburger');
  const mainNav   = document.getElementById('main-nav');

  function closeNav() {
    if (!mainNav || !hamburger) return;
    mainNav.classList.remove('open');
    hamburger.classList.remove('open');
    hamburger.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }

  function openNav() {
    if (!mainNav || !hamburger) return;
    mainNav.classList.add('open');
    hamburger.classList.add('open');
    hamburger.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  }

  if (hamburger && mainNav) {
    hamburger.addEventListener('click', (e) => {
      e.stopPropagation();
      const isOpen = mainNav.classList.contains('open');
      isOpen ? closeNav() : openNav();
    });

    // Close when a nav link is tapped
    mainNav.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', closeNav);
    });

    // Close on outside click
    document.addEventListener('click', (e) => {
      if (mainNav.classList.contains('open') && !mainNav.contains(e.target) && !hamburger.contains(e.target)) {
        closeNav();
      }
    });

    // Close on Escape key
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeNav();
    });
  }

  /*  Hero Slideshow  */
  const heroSlides = document.querySelectorAll('.hero-slide');
  const heroDots   = document.querySelectorAll('.hero-dot');
  let currentSlide = 0;
  let slideTimer   = null;

  function goToSlide(index) {
    if (!heroSlides.length) return;
    heroSlides[currentSlide].classList.remove('active');
    heroSlides[currentSlide].classList.add('prev');
    heroDots[currentSlide]?.classList.remove('active');

    setTimeout(() => {
      heroSlides[currentSlide]?.classList.remove('prev');
    }, 1000);

    currentSlide = (index + heroSlides.length) % heroSlides.length;
    heroSlides[currentSlide].classList.add('active');
    heroDots[currentSlide]?.classList.add('active');
  }

  function nextSlide() { goToSlide(currentSlide + 1); }
  function prevSlide() { goToSlide(currentSlide - 1); }

  function startTimer() {
    clearInterval(slideTimer);
    slideTimer = setInterval(nextSlide, 5500);
  }

  const heroIsStatic = document.querySelector('.hero--static');
  if (heroSlides.length > 1 && !heroIsStatic) {
    // Dot clicks
    heroDots.forEach((dot, i) => {
      dot.addEventListener('click', () => { goToSlide(i); startTimer(); });
    });

    // Arrow clicks
    document.querySelector('.hero-arrow--next')?.addEventListener('click', () => { nextSlide(); startTimer(); });
    document.querySelector('.hero-arrow--prev')?.addEventListener('click', () => { prevSlide(); startTimer(); });

    // Swipe support
    let touchStartX = 0;
    const heroEl = document.querySelector('.hero');
    if (heroEl) {
      heroEl.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; }, { passive: true });
      heroEl.addEventListener('touchend', e => {
        const diff = touchStartX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 50) { diff > 0 ? nextSlide() : prevSlide(); startTimer(); }
      }, { passive: true });
    }

    startTimer();
  }

  /*  Scroll Reveal  */
  const revealEls = document.querySelectorAll('.reveal');

  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });

    revealEls.forEach(el => observer.observe(el));
  } else {
    revealEls.forEach(el => el.classList.add('visible'));
  }

  /*  Animated counters  */
  function animateCounter(el) {
    const target = parseInt(el.dataset.target || el.textContent, 10);
    if (isNaN(target)) return;
    const duration = 1600;
    const step = 16;
    const steps = duration / step;
    let current = 0;
    const suffix = el.dataset.suffix || '';
    const timer = setInterval(() => {
      current += target / steps;
      if (current >= target) {
        current = target;
        clearInterval(timer);
      }
      el.textContent = Math.floor(current) + suffix;
    }, step);
  }

  const counters = document.querySelectorAll('.counter');
  if (counters.length && 'IntersectionObserver' in window) {
    const cObs = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          cObs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });
    counters.forEach(c => cObs.observe(c));
  }

  /*  Contact form validation  */
  const contactForm = document.getElementById('contact-form');

  if (contactForm) {
    const fields = {
      name:    { el: contactForm.querySelector('#name'),    min: 2,  msg: 'Please enter your name (at least 2 characters).' },
      email:   { el: contactForm.querySelector('#email'),   type: 'email', msg: 'Please enter a valid email address.' },
      message: { el: contactForm.querySelector('#message'), min: 10, msg: 'Please write a message (at least 10 characters).' },
    };

    function showError(el, msg) {
      el.classList.add('error');
      let err = el.nextElementSibling;
      if (!err || !err.classList.contains('form-error')) {
        err = document.createElement('span');
        err.className = 'form-error';
        el.after(err);
      }
      err.textContent = msg;
    }

    function clearError(el) {
      el.classList.remove('error');
      const err = el.nextElementSibling;
      if (err && err.classList.contains('form-error')) err.textContent = '';
    }

    function validateEmail(v) {
      return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
    }

    // Live validation
    Object.values(fields).forEach(({ el }) => {
      if (!el) return;
      el.addEventListener('blur', () => validateField(el));
      el.addEventListener('input', () => clearError(el));
    });

    function validateField(el) {
      if (!el) return true;
      const val = el.value.trim();
      const id  = el.id;
      if (id === 'name' && val.length < 2) { showError(el, fields.name.msg); return false; }
      if (id === 'email' && !validateEmail(val)) { showError(el, fields.email.msg); return false; }
      if (id === 'message' && val.length < 10) { showError(el, fields.message.msg); return false; }
      clearError(el);
      return true;
    }

    contactForm.addEventListener('submit', (e) => {
      let valid = true;
      Object.values(fields).forEach(({ el }) => {
        if (el && !validateField(el)) valid = false;
      });
      if (!valid) {
        e.preventDefault();
        contactForm.querySelector('.error')?.focus();
      } else {
        const btn = contactForm.querySelector('[type="submit"]');
        if (btn) { btn.disabled = true; btn.textContent = 'Sending…'; }
      }
    });
  }

  /*  Smooth anchor scroll  */
  document.querySelectorAll('a[href^="#"]').forEach(link => {
    link.addEventListener('click', e => {
      const id = link.getAttribute('href').slice(1);
      const target = document.getElementById(id);
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  /*  Active nav highlight on scroll  */
  const sections = document.querySelectorAll('section[id]');
  if (sections.length) {
    window.addEventListener('scroll', () => {
      let current = '';
      sections.forEach(sec => {
        if (window.scrollY >= sec.offsetTop - 120) current = sec.id;
      });
      document.querySelectorAll('.main-nav a').forEach(a => {
        a.classList.toggle('active', a.getAttribute('href') === '#' + current);
      });
    }, { passive: true });
  }

})();
