/* ==============================================
   HAIDER-2 DIGITAL LAB — GALLERY PAGE JS
   ============================================== */
document.addEventListener('DOMContentLoaded', () => {

  /* ── FILTER ── */
  document.querySelectorAll('.filt-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.filt-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const filter = btn.dataset.filter;
      document.querySelectorAll('.gal-item').forEach((item, i) => {
        const show = filter === 'all' || item.dataset.cat === filter;
        item.style.transition = `opacity .3s ease ${i * 18}ms`;
        if (show) { item.style.display = ''; setTimeout(() => item.style.opacity = '1', 10); }
        else      { item.style.opacity = '0'; setTimeout(() => item.style.display = 'none', 340); }
      });
    });
  });

  /* ── LIGHTBOX ── */
  let galleryItems = [];
  let gCurrent = 0;

  function openGalleryPhoto(el) {
    galleryItems = [...document.querySelectorAll('.gal-item[style*="display: none"]:not(.gal-item), .gal-item')].filter(i => i.style.display !== 'none');
    gCurrent = galleryItems.indexOf(el);
    setGLB(gCurrent);
    document.getElementById('lightbox')?.classList.add('show');
    document.body.style.overflow = 'hidden';
  }

  function setGLB(idx) {
    gCurrent = (idx + galleryItems.length) % galleryItems.length;
    const item  = galleryItems[gCurrent];
    const src   = item?.querySelector('img')?.src;
    const title = item?.dataset?.title || item?.querySelector('.gal-title')?.textContent || '';
    const cat   = item?.dataset?.cat   || item?.querySelector('.gal-cat')?.textContent  || '';
    const lbImg = document.getElementById('lbImg');
    const lbCap = document.getElementById('lbCaption');
    const lbCtr = document.getElementById('lbCounter');
    if (lbImg) { lbImg.style.opacity = '0'; lbImg.src = src; lbImg.onload = () => lbImg.style.opacity = '1'; }
    if (lbCap) lbCap.innerHTML = `<span style="font-size:11px;letter-spacing:.2em;color:#c8a252;text-transform:uppercase;">${cat}</span>&nbsp;&nbsp;${title}`;
    if (lbCtr) lbCtr.textContent = `${gCurrent + 1} / ${galleryItems.length}`;
  }

  window.lbNav  = dir  => setGLB(gCurrent + dir);
  window.closeLB = () => { document.getElementById('lightbox')?.classList.remove('show'); document.body.style.overflow = ''; };

  document.querySelectorAll('.gal-item').forEach(item => item.addEventListener('click', () => openGalleryPhoto(item)));

  document.getElementById('lightbox')?.addEventListener('click', e => { if (e.target.id === 'lightbox') window.closeLB(); });
  document.addEventListener('keydown', e => {
    if (!document.getElementById('lightbox')?.classList.contains('show')) return;
    if (e.key === 'Escape')    window.closeLB();
    if (e.key === 'ArrowLeft') window.lbNav(-1);
    if (e.key === 'ArrowRight')window.lbNav(1);
  });

});
