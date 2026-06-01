/* ==============================================
   HAIDER-2 DIGITAL LAB — HOME PAGE JS
   Hero slideshow + Photo category filter + Lightbox
   ============================================== */

/* ── HERO SLIDESHOW ── */
let slideIdx = 0;
const slides = document.querySelectorAll('.hero-slide');
const dots   = document.querySelectorAll('.dot');

function goSlide(n) {
  slides[slideIdx]?.classList.remove('active');
  dots[slideIdx]?.classList.remove('active');
  slideIdx = (n + slides.length) % slides.length;
  slides[slideIdx]?.classList.add('active');
  dots[slideIdx]?.classList.add('active');
}
setInterval(() => goSlide(slideIdx + 1), 5000);

/* ── PHOTO CATEGORY FILTER ── */
function showCategory(cat, btn) {
  // Update button states
  document.querySelectorAll('.mcat-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');

  const items = document.querySelectorAll('#photoGrid .pgrid-item');
  items.forEach((item, i) => {
    const match = cat === 'all' || item.dataset.cat === cat;
    item.style.transition = `opacity .3s ease ${i * 20}ms, transform .3s ease ${i * 20}ms`;
    if (match) {
      item.classList.remove('hide');
      item.style.opacity = '0';
      item.style.transform = 'scale(.95)';
      requestAnimationFrame(() => {
        item.style.opacity = '1';
        item.style.transform = 'scale(1)';
      });
    } else {
      item.style.opacity = '0';
      item.style.transform = 'scale(.95)';
      setTimeout(() => item.classList.add('hide'), 300);
    }
  });
}

/* ── LIGHTBOX ── */
let lbItems = [];
let lbCurrent = 0;

function openPhoto(el) {
  const img   = el.querySelector('img');
  const title = el.dataset.title || el.querySelector('.pgrid-title')?.textContent || '';
  lbItems = [...document.querySelectorAll('#photoGrid .pgrid-item:not(.hide)')];
  lbCurrent = lbItems.indexOf(el);
  setLB(lbCurrent);
  document.getElementById('lightbox')?.classList.add('show');
  document.body.style.overflow = 'hidden';
}

function setLB(idx) {
  lbCurrent = (idx + lbItems.length) % lbItems.length;
  const item  = lbItems[lbCurrent];
  const src   = item?.querySelector('img')?.src;
  const title = item?.dataset?.title || item?.querySelector('.pgrid-title')?.textContent || '';
  const cat   = item?.dataset?.cat || '';
  const lbImg = document.getElementById('lbImg');
  const lbCap = document.getElementById('lbCaption');
  const lbCtr = document.getElementById('lbCounter');
  if (lbImg) { lbImg.style.opacity = '0'; lbImg.src = src; lbImg.onload = () => lbImg.style.opacity = '1'; }
  if (lbCap) lbCap.innerHTML = `<span style="font-size:11px;letter-spacing:.2em;color:#c8a252;text-transform:uppercase;">${cat}</span>&nbsp;&nbsp;${title}`;
  if (lbCtr) lbCtr.textContent = `${lbCurrent + 1} / ${lbItems.length}`;
}

function lbNav(dir) { setLB(lbCurrent + dir); }

function closeLB() {
  document.getElementById('lightbox')?.classList.remove('show');
  document.body.style.overflow = '';
}

// Keyboard navigation
document.addEventListener('keydown', e => {
  if (!document.getElementById('lightbox')?.classList.contains('show')) return;
  if (e.key === 'Escape')     closeLB();
  if (e.key === 'ArrowLeft')  lbNav(-1);
  if (e.key === 'ArrowRight') lbNav(1);
});

// Close on backdrop click
document.getElementById('lightbox')?.addEventListener('click', e => {
  if (e.target.id === 'lightbox') closeLB();
});
