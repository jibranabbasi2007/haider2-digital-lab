/* ==============================================
   HAIDER-2 DIGITAL LAB — CONTACT JS
   ============================================== */
document.addEventListener('DOMContentLoaded', () => {
  const form   = document.getElementById('contactForm');
  const status = document.getElementById('formStatus');
  const sbtn   = document.getElementById('submitBtn');

  form?.addEventListener('submit', async e => {
    e.preventDefault();
    sbtn.disabled = true;
    sbtn.innerHTML = '<span>Sending…</span>';
    try {
      const res  = await fetch('php/contact.php', { method: 'POST', body: new FormData(form) });
      const data = await res.json();
      if (data.success) {
        status.className = 'form-status ok';
        status.textContent = '✅ ' + (data.message || 'Message sent! We\'ll reply within 24 hours.');
        form.reset();
        sbtn.innerHTML = '<span>Sent ✓</span>';
      } else throw new Error(data.message || 'Error');
    } catch(err) {
      status.className = 'form-status err';
      status.textContent = '❌ ' + err.message;
      sbtn.disabled = false;
      sbtn.innerHTML = '<span>Send Message →</span>';
    }
    status.scrollIntoView({ behavior: 'smooth', block: 'center' });
  });
});
