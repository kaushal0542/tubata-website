/* ═══════════════════════════════════════════════════════════════
   TUBATA RESTAURANT — main.js
   Handles: preloader, navbar, tabs, gallery lightbox,
            testimonials slider, video modal, back-to-top,
            menu nav spy, scroll animations, form UX
═══════════════════════════════════════════════════════════════ */

'use strict';

/* ─────────────────────────────────────────────────────────────
   HELPERS
───────────────────────────────────────────────────────────── */
const qs  = (sel, ctx = document) => ctx.querySelector(sel);
const qsa = (sel, ctx = document) => [...ctx.querySelectorAll(sel)];

/* ─────────────────────────────────────────────────────────────
   1. PRELOADER
───────────────────────────────────────────────────────────── */
(function initPreloader() {
  const loader = qs('#preloader');
  if (!loader) return;

  const hide = () => {
    loader.classList.add('hidden');
    document.body.style.overflow = '';
  };

  document.body.style.overflow = 'hidden';

  if (document.readyState === 'complete') {
    setTimeout(hide, 500);
  } else {
    window.addEventListener('load', () => setTimeout(hide, 500), { once: true });
    setTimeout(hide, 3000);
  }
})();


/* ─────────────────────────────────────────────────────────────
   2. HERO VIDEO SLIDER
───────────────────────────────────────────────────────────── */
(function initHeroVideoSlider() {
  const slider = qs('#heroVideoSlider');
  if (!slider) return;

  const slides = qsa('.hero-video-slide', slider);
  const dots = qsa('.hero-video-dot');
  const prev = qs('#heroVideoPrev');
  const next = qs('#heroVideoNext');
  const muteBtn = qs('#heroVideoMute');
  if (slides.length < 2) return;

  let current = 0;
  let timer = null;
  let isMuted = true;

  const updateMuteButton = () => {
    if (!muteBtn) return;
    const icon = qs('i', muteBtn);
    if (icon) icon.className = isMuted ? 'fas fa-volume-mute' : 'fas fa-volume-up';
    muteBtn.setAttribute('aria-label', isMuted ? 'Unmute video' : 'Mute video');
    muteBtn.setAttribute('aria-pressed', String(!isMuted));
  };

  const applyAudioState = (video) => {
    if (!video) return;
    video.muted = isMuted;
    video.volume = 1;
  };

  const showSlide = (index, restart = true) => {
    current = (index + slides.length) % slides.length;

    slides.forEach((slide, i) => {
      const video = qs('video', slide);
      const active = i === current;
      slide.classList.toggle('active', active);
      applyAudioState(video);

      if (active) {
        video?.play().catch(() => {});
      } else {
        video?.pause();
        if (video) video.currentTime = 0;
      }
    });

    dots.forEach((dot, i) => {
      dot.classList.toggle('active', i === current);
      dot.setAttribute('aria-current', i === current ? 'true' : 'false');
    });

    updateMuteButton();
    if (restart) startAuto();
  };

  const startAuto = () => {
    clearInterval(timer);
    timer = setInterval(() => showSlide(current + 1, false), 15000);
  };

  const toggleMute = () => {
    isMuted = !isMuted;
    const activeVideo = qs('video', slides[current]);
    applyAudioState(activeVideo);
    activeVideo?.play().catch(() => {});
    updateMuteButton();
  };

  prev?.addEventListener('click', () => showSlide(current - 1));
  next?.addEventListener('click', () => showSlide(current + 1));
  dots.forEach(dot => dot.addEventListener('click', () => showSlide(Number(dot.dataset.slide))));
  muteBtn?.addEventListener('click', toggleMute);

  slider.addEventListener('mouseenter', () => clearInterval(timer));
  slider.addEventListener('mouseleave', startAuto);

  showSlide(0, false);
  startAuto();
})();


/* ─────────────────────────────────────────────────────────────
   2. STANDALONE VIDEO AUDIO CONTROLS
   Adds the same mute/unmute behaviour to content videos.
───────────────────────────────────────────────────────────── */
(function initStandaloneVideoAudioControls() {
  const buttons = qsa('.video-audio-toggle');
  if (!buttons.length) return;

  buttons.forEach((button) => {
    const wrap = button.closest('.video-control-wrap');
    const video = wrap?.querySelector('video');
    if (!video) return;

    let isMuted = true;
    video.muted = true;
    video.volume = 1;

    const updateButton = () => {
      const icon = qs('i', button);
      if (icon) icon.className = isMuted ? 'fas fa-volume-mute' : 'fas fa-volume-up';
      button.setAttribute('aria-label', isMuted ? 'Unmute video' : 'Mute video');
      button.setAttribute('aria-pressed', String(!isMuted));
    };

    button.addEventListener('click', () => {
      isMuted = !isMuted;
      video.muted = isMuted;
      video.volume = 1;
      if (!isMuted) video.play().catch(() => {});
      updateButton();
    });

    updateButton();
  });
})();


/* ─────────────────────────────────────────────────────────────
   3. NAVBAR — scroll effect + hamburger
───────────────────────────────────────────────────────────── */
(function initNavbar() {
  const navbar    = qs('#navbar');
  const hamburger = qs('#hamburger');
  const navLinks  = qs('#navLinks');
  if (!navbar) return;

  // Scroll class
  const onScroll = () => {
    navbar.classList.toggle('scrolled', window.scrollY > 60);
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Mobile menu toggle
  if (hamburger && navLinks) {
    hamburger.addEventListener('click', () => {
      const open = navLinks.classList.toggle('open');
      hamburger.classList.toggle('open', open);
      hamburger.setAttribute('aria-expanded', open);
    });

    // Close on link click
    qsa('a', navLinks).forEach(link => {
      link.addEventListener('click', () => {
        navLinks.classList.remove('open');
        hamburger.classList.remove('open');
        hamburger.setAttribute('aria-expanded', false);
      });
    });

    // Close on outside click
    document.addEventListener('click', e => {
      if (!navbar.contains(e.target)) {
        navLinks.classList.remove('open');
        hamburger.classList.remove('open');
        hamburger.setAttribute('aria-expanded', 'false');
      }
    });
  }
})();



/* ─────────────────────────────────────────────────────────────
   3. AOS (Animate On Scroll) — init
───────────────────────────────────────────────────────────── */
(function initAOS() {
  if (typeof AOS === 'undefined') return;
  AOS.init({
    duration: 800,
    easing: 'ease-out-cubic',
    once: true,
    offset: 80,
    delay: 0,
  });
})();


/* ─────────────────────────────────────────────────────────────
   4. HOMEPAGE MENU TABS
───────────────────────────────────────────────────────────── */
(function initMenuTabs() {
  const tabBtns     = qsa('.tab-btn');
  const tabContents = qsa('.tab-content');
  if (!tabBtns.length) return;

  tabBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const target = btn.dataset.tab;

      // Toggle active btn
      tabBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      // Toggle active content with fade
      tabContents.forEach(tc => {
        if (tc.id === `tab-${target}`) {
          tc.style.opacity = '0';
          tc.classList.add('active');
          requestAnimationFrame(() => {
            tc.style.transition = 'opacity 0.35s ease';
            tc.style.opacity = '1';
          });
        } else {
          tc.classList.remove('active');
          tc.style.opacity = '';
          tc.style.transition = '';
        }
      });

      // Re-trigger AOS for newly shown items
      if (typeof AOS !== 'undefined') {
        setTimeout(() => AOS.refresh(), 50);
      }
    });
  });
})();


/* ─────────────────────────────────────────────────────────────
   5. GALLERY LIGHTBOX
───────────────────────────────────────────────────────────── */
(function initLightbox() {
  const lightbox  = qs('#lightbox');
  const lbImg     = qs('#lightboxImg');
  const lbClose   = qs('#lightboxClose');
  const lbPrev    = qs('#lightboxPrev');
  const lbNext    = qs('#lightboxNext');
  const galleryItems = qsa('.gallery-item');
  if (!lightbox || !galleryItems.length) return;

  let currentIndex = 0;
  const images = galleryItems.map(item => ({
    src: qs('img', item).src,
    alt: qs('img', item).alt,
  }));

  const open = (index) => {
    currentIndex = index;
    lbImg.src = images[currentIndex].src;
    lbImg.alt = images[currentIndex].alt;
    lightbox.classList.add('active');
    document.body.style.overflow = 'hidden';
  };

  const close = () => {
    lightbox.classList.remove('active');
    document.body.style.overflow = '';
    // slight delay to avoid src flash
    setTimeout(() => { lbImg.src = ''; }, 400);
  };

  const prev = () => {
    currentIndex = (currentIndex - 1 + images.length) % images.length;
    swapImage(images[currentIndex]);
  };

  const next = () => {
    currentIndex = (currentIndex + 1) % images.length;
    swapImage(images[currentIndex]);
  };

  const swapImage = ({ src, alt }) => {
    lbImg.style.opacity = '0';
    lbImg.style.transform = 'scale(0.96)';
    setTimeout(() => {
      lbImg.src = src;
      lbImg.alt = alt;
      lbImg.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
      lbImg.style.opacity = '1';
      lbImg.style.transform = 'scale(1)';
    }, 200);
  };

  galleryItems.forEach((item, i) => {
    item.addEventListener('click', () => open(i));
    item.setAttribute('tabindex', '0');
    item.addEventListener('keydown', e => {
      if (e.key === 'Enter' || e.key === ' ') open(i);
    });
  });

  if (lbClose) lbClose.addEventListener('click', close);
  if (lbPrev)  lbPrev.addEventListener('click', prev);
  if (lbNext)  lbNext.addEventListener('click', next);

  // Close on backdrop click
  lightbox.addEventListener('click', e => {
    if (e.target === lightbox) close();
  });

  // Keyboard navigation
  document.addEventListener('keydown', e => {
    if (!lightbox.classList.contains('active')) return;
    if (e.key === 'Escape')      close();
    if (e.key === 'ArrowLeft')   prev();
    if (e.key === 'ArrowRight')  next();
  });

  // Touch swipe
  let touchStartX = 0;
  lightbox.addEventListener('touchstart', e => {
    touchStartX = e.changedTouches[0].clientX;
  }, { passive: true });
  lightbox.addEventListener('touchend', e => {
    const diff = touchStartX - e.changedTouches[0].clientX;
    if (Math.abs(diff) > 50) diff > 0 ? next() : prev();
  }, { passive: true });
})();


/* ─────────────────────────────────────────────────────────────
   6. TESTIMONIALS SLIDER
───────────────────────────────────────────────────────────── */
(function initTestimonials() {
  const track   = qs('#testimonialTrack');
  const dotsWrap= qs('#sliderDots');
  const prevBtn = qs('#prevSlide');
  const nextBtn = qs('#nextSlide');
  if (!track) return;

  const items = qsa('.testimonial-item', track);
  if (!items.length) return;

  let current   = 0;
  let autoTimer = null;
  const total   = items.length;

  // Build dots
  items.forEach((_, i) => {
    const dot = document.createElement('button');
    dot.className = 'slider-dot' + (i === 0 ? ' active' : '');
    dot.setAttribute('aria-label', `Go to review ${i + 1}`);
    dot.addEventListener('click', () => goTo(i));
    if (dotsWrap) dotsWrap.appendChild(dot);
  });

  const getDots = () => qsa('.slider-dot', dotsWrap);

  const goTo = (index) => {
    current = (index + total) % total;
    track.style.transform = `translateX(-${current * 100}%)`;
    getDots().forEach((d, i) => d.classList.toggle('active', i === current));
  };

  const autoPlay = () => {
    clearInterval(autoTimer);
    autoTimer = setInterval(() => goTo(current + 1), 5500);
  };

  if (prevBtn) prevBtn.addEventListener('click', () => { goTo(current - 1); autoPlay(); });
  if (nextBtn) nextBtn.addEventListener('click', () => { goTo(current + 1); autoPlay(); });

  // Touch swipe
  let startX = 0;
  track.addEventListener('touchstart', e => { startX = e.changedTouches[0].clientX; }, { passive: true });
  track.addEventListener('touchend',   e => {
    const diff = startX - e.changedTouches[0].clientX;
    if (Math.abs(diff) > 40) { goTo(diff > 0 ? current + 1 : current - 1); autoPlay(); }
  }, { passive: true });

  // Pause on hover
  track.parentElement.addEventListener('mouseenter', () => clearInterval(autoTimer));
  track.parentElement.addEventListener('mouseleave', autoPlay);

  autoPlay();
})();


/* ─────────────────────────────────────────────────────────────
   8. BACK TO TOP
───────────────────────────────────────────────────────────── */
(function initBackToTop() {
  const btn = qs('#backToTop');
  if (!btn) return;

  window.addEventListener('scroll', () => {
    btn.classList.toggle('visible', window.scrollY > 500);
  }, { passive: true });

  btn.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
})();


/* ─────────────────────────────────────────────────────────────
   9. MENU PAGE — sticky nav active pill on scroll
───────────────────────────────────────────────────────────── */
(function initMenuNavSpy() {
  const pills   = qsa('.menu-nav-pill');
  const sections= qsa('.menu-section[id]');
  if (!pills.length || !sections.length) return;

  const navHeight = () => parseInt(getComputedStyle(document.documentElement).getPropertyValue('--nav-height') || '80') + 56;

  const onScroll = () => {
    let active = sections[0];
    sections.forEach(sec => {
      if (window.scrollY >= sec.offsetTop - navHeight() - 20) active = sec;
    });

    pills.forEach(p => {
      const href = p.getAttribute('href').replace('#', '');
      p.classList.toggle('active', href === active.id);
    });
  };

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Smooth scroll for pills
  pills.forEach(pill => {
    pill.addEventListener('click', e => {
      e.preventDefault();
      const target = qs(pill.getAttribute('href'));
      if (!target) return;
      const offset = navHeight() + 10;
      window.scrollTo({
        top: target.offsetTop - offset,
        behavior: 'smooth',
      });
    });
  });
})();


/* ─────────────────────────────────────────────────────────────
   10. PARALLAX — hero & CTA banner subtle depth
───────────────────────────────────────────────────────────── */
(function initParallax() {
  const heroVideo = qs('.hero-video');
  if (!heroVideo) return;

  // Only on non-touch devices
  if (window.matchMedia('(hover: hover)').matches) {
    window.addEventListener('scroll', () => {
      const y = window.scrollY;
      heroVideo.style.transform = `translateY(${y * 0.3}px)`;
    }, { passive: true });
  }
})();


/* ─────────────────────────────────────────────────────────────
   11. NUMBER COUNTER ANIMATION — about stats
───────────────────────────────────────────────────────────── */
(function initCounters() {
  const statNums = qsa('.stat-num');
  if (!statNums.length) return;

  const animate = (el) => {
    const target = parseInt(el.textContent.replace(/\D/g, ''), 10);
    const suffix = el.textContent.replace(/[\d]/g, '');
    if (isNaN(target)) return;

    let start = 0;
    const duration = 1800;
    const startTime = performance.now();

    const step = (now) => {
      const elapsed  = now - startTime;
      const progress = Math.min(elapsed / duration, 1);
      // ease-out-expo
      const eased = 1 - Math.pow(2, -10 * progress);
      start = Math.round(eased * target);
      el.textContent = start + suffix;
      if (progress < 1) requestAnimationFrame(step);
      else el.textContent = target + suffix;
    };
    requestAnimationFrame(step);
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animate(entry.target);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.6 });

  statNums.forEach(el => observer.observe(el));
})();


/* ─────────────────────────────────────────────────────────────
   12. FORM ENHANCEMENTS — floating labels + date min
───────────────────────────────────────────────────────────── */
(function initForms() {
  // Set date minimum to today
  const dateInputs = qsa('input[type="date"]');
  const today = new Date().toISOString().split('T')[0];
  dateInputs.forEach(input => {
    if (!input.getAttribute('min')) input.setAttribute('min', today);
  });

  // Input focus ring colour feedback
  const formFields = qsa('input, select, textarea');
  formFields.forEach(field => {
    field.addEventListener('invalid', () => {
      field.style.borderColor = '#f87171';
    });
    field.addEventListener('input', () => {
      field.style.borderColor = '';
    });
  });
})();


/* ─────────────────────────────────────────────────────────────
   13. SMOOTH ANCHOR SCROLLING (all pages)
───────────────────────────────────────────────────────────── */
(function initSmoothScroll() {
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', e => {
      const href = anchor.getAttribute('href');
      if (href === '#' || href === '#!') return;
      const target = document.querySelector(href);
      if (!target) return;
      e.preventDefault();
      const navH = parseInt(
        getComputedStyle(document.documentElement).getPropertyValue('--nav-height') || '80'
      );
      window.scrollTo({
        top: target.offsetTop - navH - 10,
        behavior: 'smooth',
      });
    });
  });
})();


/* ─────────────────────────────────────────────────────────────
   14. TICKER — pause on hover
───────────────────────────────────────────────────────────── */
(function initTicker() {
  const ticker = qs('.ticker');
  if (!ticker) return;
  ticker.addEventListener('mouseenter', () => ticker.style.animationPlayState = 'paused');
  ticker.addEventListener('mouseleave', () => ticker.style.animationPlayState = 'running');
})();


/* ─────────────────────────────────────────────────────────────
   15. IMAGE LAZY LOAD FALLBACK (native + observer)
───────────────────────────────────────────────────────────── */
(function initLazyImages() {
  if ('loading' in HTMLImageElement.prototype) return; // native lazy loading supported

  const images = qsa('img[loading="lazy"]');
  if (!images.length) return;

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const img = entry.target;
        if (img.dataset.src) img.src = img.dataset.src;
        observer.unobserve(img);
      }
    });
  }, { rootMargin: '200px' });

  images.forEach(img => observer.observe(img));
})();


/* ─────────────────────────────────────────────────────────────
   16. INSTA GRID — stagger entrance animation
───────────────────────────────────────────────────────────── */
(function initInstaGrid() {
  const items = qsa('.insta-item');
  if (!items.length) return;

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry, i) => {
      if (entry.isIntersecting) {
        setTimeout(() => {
          entry.target.style.opacity    = '1';
          entry.target.style.transform  = 'translateY(0)';
        }, i * 80);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  items.forEach(item => {
    item.style.opacity   = '0';
    item.style.transform = 'translateY(20px)';
    item.style.transition= 'opacity 0.5s ease, transform 0.5s ease';
    observer.observe(item);
  });
})();


/* ─────────────────────────────────────────────────────────────
   17. PAGE HERO — Ken Burns zoom effect
───────────────────────────────────────────────────────────── */
(function initPageHero() {
  const hero = qs('.page-hero');
  if (!hero) return;

  // Animate the background-image scale via the ::before pseudo
  hero.style.overflow = 'hidden';

  const style = document.createElement('style');
  style.textContent = `
    .page-hero::before {
      content: '';
      position: absolute;
      inset: -5%;
      background: inherit;
      background-size: cover;
      background-position: center;
      animation: kenBurns 12s ease-in-out infinite alternate;
    }
    @keyframes kenBurns {
      from { transform: scale(1);    }
      to   { transform: scale(1.06); }
    }
  `;
  document.head.appendChild(style);
})();


/* ─────────────────────────────────────────────────────────────
   18. EXPERIENCE CARDS — mouse-move tilt (desktop only)
───────────────────────────────────────────────────────────── */
(function initTiltCards() {
  if (!window.matchMedia('(hover: hover)').matches) return;

  const cards = qsa('.exp-card');
  cards.forEach(card => {
    card.addEventListener('mousemove', e => {
      const rect  = card.getBoundingClientRect();
      const x     = e.clientX - rect.left;
      const y     = e.clientY - rect.top;
      const centerX = rect.width  / 2;
      const centerY = rect.height / 2;
      const rotateX = ((y - centerY) / centerY) * -5;
      const rotateY = ((x - centerX) / centerX) *  5;
      card.style.transform = `perspective(600px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.02)`;
    });

    card.addEventListener('mouseleave', () => {
      card.style.transform = '';
      card.style.transition = 'transform 0.5s ease';
    });
  });
})();


/* ─────────────────────────────────────────────────────────────
   19. NAVIGATION ACTIVE STATE on scroll (single-page sections)
───────────────────────────────────────────────────────────── */
(function initScrollSpy() {
  const sections = qsa('section[id]');
  const navItems = qsa('.nav-links a[href]');
  if (!sections.length || !navItems.length) return;

  const onScroll = () => {
    const scrollPos = window.scrollY + 120;
    sections.forEach(sec => {
      if (
        sec.offsetTop <= scrollPos &&
        sec.offsetTop + sec.offsetHeight > scrollPos
      ) {
        const id = sec.getAttribute('id');
        navItems.forEach(link => {
          const href = link.getAttribute('href');
          const match = href && (href.includes(`#${id}`) || href.endsWith(id));
          link.classList.toggle('active', !!match);
        });
      }
    });
  };

  window.addEventListener('scroll', onScroll, { passive: true });
})();


/* ─────────────────────────────────────────────────────────────
   20. RESERVATION FORM — guest count live label
───────────────────────────────────────────────────────────── */
(function initReservationExtras() {
  const guestsSelect = qs('#guests');
  if (!guestsSelect) return;

  guestsSelect.addEventListener('change', () => {
    const val = parseInt(guestsSelect.value);
    if (val >= 10) {
      let note = qs('.large-party-note');
      if (!note) {
        note = document.createElement('p');
        note.className = 'large-party-note form-note';
        note.style.color = 'var(--gold)';
        note.style.marginTop = '6px';
        guestsSelect.parentElement.appendChild(note);
      }
      note.textContent = '★ For large groups, our events team will contact you to confirm.';
    } else {
      const existing = qs('.large-party-note');
      if (existing) existing.remove();
    }
  });
})();

/* ─────────────────────────────────────────────────────────────
   21. RESERVATION — subtle interactive dark-theme glow
   Visual enhancement only; form submission/validation is untouched.
───────────────────────────────────────────────────────────── */
(function initReservationThemeMotion() {
  const card = qs('.reservation-form-card');
  if (!card) return;

  card.classList.add('reservation-live');

  const moveGlow = (e) => {
    const rect = card.getBoundingClientRect();
    const x = ((e.clientX - rect.left) / rect.width) * 100;
    const y = ((e.clientY - rect.top) / rect.height) * 100;
    card.style.setProperty('--glow-x', `${Math.max(0, Math.min(100, x))}%`);
    card.style.setProperty('--glow-y', `${Math.max(0, Math.min(100, y))}%`);
  };

  if (window.matchMedia('(hover: hover)').matches) {
    card.addEventListener('pointermove', moveGlow, { passive: true });
  }

  const fields = qsa('.res-form input, .res-form select, .res-form textarea');
  fields.forEach(field => {
    field.addEventListener('focus', () => card.classList.add('reservation-field-focus'));
    field.addEventListener('blur', () => card.classList.remove('reservation-field-focus'));
  });
})();
