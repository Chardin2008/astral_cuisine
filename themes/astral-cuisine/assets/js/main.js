(function () {
  const body = document.body;
  const header = document.querySelector('[data-site-header]');
  const toggle = document.querySelector('[data-menu-toggle]');
  const menu = document.querySelector('[data-menu]');
  const loader = document.querySelector('.orbital-loader');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  body.classList.add('loader-active');

  const hideLoader = () => {
    if (!loader) {
      return;
    }
    loader.classList.add('is-hidden');
    body.classList.remove('loader-active');

    window.setTimeout(() => {
      document.querySelectorAll('img').forEach((image) => {
        image.loading = 'eager';
        if (image.dataset && image.dataset.src && !image.src) {
          image.src = image.dataset.src;
        }
        if (typeof image.decode === 'function') {
          image.decode().catch(() => {});
        }
      });
    }, 180);
  };

  if (reducedMotion) {
    hideLoader();
  } else {
    window.setTimeout(hideLoader, 1450);
  }

  const onScroll = () => {
    if (!header) {
      return;
    }
    header.classList.toggle('is-scrolled', window.scrollY > 18);
  };

  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  const navLinks = Array.from(document.querySelectorAll('.nav-list a[href*="#"]'));
  const sections = navLinks
    .map((link) => {
      const id = link.hash ? link.hash.slice(1) : '';
      const section = id ? document.getElementById(id) : null;
      return section ? { link, section } : null;
    })
    .filter(Boolean);

  const updateActiveNav = () => {
    if (!sections.length) {
      return;
    }
    const current = sections.reduce((active, item) => {
      const rect = item.section.getBoundingClientRect();
      return rect.top < window.innerHeight * 0.42 ? item : active;
    }, sections[0]);

    navLinks.forEach((link) => link.classList.remove('is-active'));
    current.link.classList.add('is-active');
  };

  updateActiveNav();
  window.addEventListener('scroll', updateActiveNav, { passive: true });

  if (toggle && menu && header) {
    toggle.addEventListener('click', () => {
      const isOpen = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', String(!isOpen));
      menu.classList.toggle('is-open', !isOpen);
      header.classList.toggle('is-open', !isOpen);
    });

    menu.addEventListener('click', (event) => {
      const target = event.target;
      if (!(target instanceof HTMLAnchorElement)) {
        return;
      }
      toggle.setAttribute('aria-expanded', 'false');
      menu.classList.remove('is-open');
      header.classList.remove('is-open');
    });
  }

  const revealTargets = document.querySelectorAll(
    '.section-heading, .concept-layout, .universe-copy, .orbital-image, .image-card, .method-image, .method-copy, .post-card, .testimonial-grid blockquote, .contact-copy, .contact-form-wrap, .final-cta > *'
  );

  revealTargets.forEach((item, index) => {
    item.classList.add('reveal-item', `reveal-delay-${index % 4}`);
  });

  if (reducedMotion || !('IntersectionObserver' in window)) {
    revealTargets.forEach((item) => item.classList.add('is-visible'));
  } else {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) {
          return;
        }
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      });
    }, { threshold: 0.16, rootMargin: '0px 0px -8% 0px' });

    revealTargets.forEach((item) => observer.observe(item));
  }

  const heroVisual = document.querySelector('.hero-visual img');
  if (heroVisual && !reducedMotion) {
    window.addEventListener('scroll', () => {
      const offset = Math.min(window.scrollY * 0.035, 18);
      heroVisual.style.transform = `translateY(${offset}px) scale(1.01)`;
    }, { passive: true });
  }
})();
