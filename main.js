/* ==============================================
   HAIDER-2 DIGITAL LAB — MAIN JS
   No cursor animation. Clean version.
   ============================================== */
document.addEventListener('DOMContentLoaded', () => {

  /* ── LOADER ── */
  const loader    = document.getElementById('loader');
  const loaderFill = document.getElementById('loaderFill');
  const loaderPct  = document.getElementById('loaderPct');
  if (loader) {
    let p = 0;
    const tick = setInterval(() => {
      p = Math.min(p + Math.random() * 14, 100);
      if (loaderFill) loaderFill.style.width = p + '%';
      if (loaderPct)  loaderPct.textContent  = Math.floor(p) + '%';
      if (p >= 100) {
        clearInterval(tick);
        setTimeout(() => loader.classList.add('gone'), 400);
      }
    }, 80);
  }

  /* ── NAVBAR SCROLL ── */
  const nav = document.getElementById('nav');
  window.addEventListener('scroll', () => {
    nav?.classList.toggle('stuck', window.scrollY > 60);
  });

  /* ── HAMBURGER MENU ── */
  const ham    = document.getElementById('hamburger');
  const nLinks = document.getElementById('navLinks');

  function closeMenu() {
    nLinks?.classList.remove('open');
    ham?.querySelectorAll('span').forEach(s => s.style.cssText = '');
  }

  ham?.addEventListener('click', () => {
    const isOpen = nLinks?.classList.toggle('open');
    const sp = ham.querySelectorAll('span');
    if (isOpen) {
      sp[0].style.cssText = 'transform:rotate(45deg) translate(5px,5px)';
      sp[1].style.opacity = '0';
      sp[2].style.cssText = 'transform:rotate(-45deg) translate(5px,-5px)';
    } else {
      sp.forEach(s => s.style.cssText = '');
    }
  });

  document.addEventListener('click', e => {
    if (!nav?.contains(e.target)) closeMenu();
  });

  nLinks?.querySelectorAll('a').forEach(a => a.addEventListener('click', closeMenu));

  /* ── COUNTER ANIMATION ── */
  document.querySelectorAll('[data-target]').forEach(el => {
    new IntersectionObserver((entries, obs) => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          const target = +el.dataset.target;
          let v = 0;
          const step = target / 60;
          const t = setInterval(() => {
            v = Math.min(v + step, target);
            el.textContent = Math.floor(v).toLocaleString();
            if (v >= target) clearInterval(t);
          }, 25);
          obs.unobserve(el);
        }
      });
    }, { threshold: 0.5 }).observe(el);
  });

  /* ── SCROLL REVEAL ── */
  const ro = new IntersectionObserver((entries) => {
    entries.forEach((e, i) => {
      if (e.isIntersecting) {
        setTimeout(() => e.target.classList.add('visible'), i * 70);
        ro.unobserve(e.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

  document.querySelectorAll(
    '.srv-card, .testi-card, .val-card, .team-card, .pkg-card, .svc-detail, .ab-stat, .service-card, .package-card, .testimonial-card'
  ).forEach(el => { el.classList.add('reveal'); ro.observe(el); });

  /* ── FAQ ACCORDION ── */
  document.querySelectorAll('.faq-q, .faq-question').forEach(btn => {
    btn.addEventListener('click', () => {
      const item = btn.closest('.faq-item');
      const open = item.classList.contains('open');
      document.querySelectorAll('.faq-item.open').forEach(i => i.classList.remove('open'));
      if (!open) item.classList.add('open');
    });
  });

});
