/* ================================================================
   MAIN.JS — HOUSSOU Farel Portfolio
   ================================================================ */

document.addEventListener('DOMContentLoaded', () => {

  // ── Page loaded ────────────────────────────────────────────────
  document.body.classList.add('loaded');

  // ── Barre de progression scroll ───────────────────────────────
  const progressBar = document.getElementById('progress-bar');
  if (progressBar) {
    const updateProgress = () => {
      const scrolled  = window.scrollY;
      const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
      progressBar.style.width = ((scrolled / maxScroll) * 100).toFixed(1) + '%';
    };
    window.addEventListener('scroll', updateProgress, { passive: true });
  }

  // ── Navbar scroll effect ───────────────────────────────────────
  const navbar = document.querySelector('.navbar-custom');
  if (navbar) {
    const onScroll = () => navbar.classList.toggle('scrolled', window.scrollY > 60);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // ── Menu hamburger ─────────────────────────────────────────────
  const hamburger = document.querySelector('.hamburger');
  const mobileNav = document.querySelector('.mobile-nav');

  if (hamburger && mobileNav) {
    hamburger.addEventListener('click', () => {
      const isOpen = mobileNav.classList.toggle('open');
      hamburger.setAttribute('aria-expanded', String(isOpen));
      const [s1, s2, s3] = hamburger.querySelectorAll('span');
      if (isOpen) {
        s1.style.transform = 'rotate(45deg) translate(5px, 5px)';
        s2.style.opacity   = '0';
        s3.style.transform = 'rotate(-45deg) translate(5px, -5px)';
      } else {
        s1.style.transform = s3.style.transform = '';
        s2.style.opacity   = '1';
      }
    });

    mobileNav.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        mobileNav.classList.remove('open');
        hamburger.querySelectorAll('span').forEach((s, i) => {
          s.style.transform = '';
          s.style.opacity   = i === 1 ? '1' : '';
        });
      });
    });
  }

  // ── AOS – Animate On Scroll ────────────────────────────────────
  if (typeof AOS !== 'undefined') {
    AOS.init({
      duration: 680,
      easing:   'ease-out-cubic',
      once:     true,
      offset:   55,
    });
  }

  // ── Smooth scroll sur les ancres internes ─────────────────────
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', e => {
      const id     = anchor.getAttribute('href');
      const target = document.querySelector(id);
      if (!target) return;
      e.preventDefault();
      const navH = navbar ? navbar.offsetHeight : 80;
      window.scrollTo({
        top:      target.getBoundingClientRect().top + window.scrollY - navH - 16,
        behavior: 'smooth',
      });
    });
  });

  // ── Lien actif dans la navbar (Intersection Observer) ─────────
  const sections  = document.querySelectorAll('section[id]');
  const navAnchors = document.querySelectorAll('.nav-links a[href^="#"]');

  if (sections.length && navAnchors.length) {
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        const id = '#' + entry.target.id;
        navAnchors.forEach(a => {
          a.classList.toggle('active', a.getAttribute('href') === id);
        });
      });
    }, { rootMargin: '-40% 0px -55% 0px' });

    sections.forEach(s => observer.observe(s));
  }

  // ── Compteur animé (stats hero) ───────────────────────────────
  const animateCount = (el) => {
    const raw   = el.textContent.trim();
    const isPlus = raw.endsWith('+');
    const isPct  = raw.endsWith('%');
    const end   = parseInt(raw);
    if (isNaN(end)) return;
    const duration = 1400;
    const step     = 16;
    const increment = end / (duration / step);
    let current = 0;

    const tick = () => {
      current += increment;
      if (current >= end) {
        el.textContent = end + (isPlus ? '+' : isPct ? '%' : '');
        return;
      }
      el.textContent = Math.floor(current) + (isPlus ? '+' : isPct ? '%' : '');
      setTimeout(tick, step);
    };
    tick();
  };

  const statsObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      entry.target.querySelectorAll('.stat-number').forEach(animateCount);
      statsObserver.unobserve(entry.target);
    });
  }, { threshold: 0.5 });

  const statsBlock = document.querySelector('.hero-stats');
  if (statsBlock) statsObserver.observe(statsBlock);

});
