/* ==============================================
   HAIDER-2 DIGITAL LAB — BOOKING JS
   ============================================== */
document.addEventListener('DOMContentLoaded', () => {

  /* ── Set min date to today ── */
  const dateInput = document.getElementById('event_date');
  if (dateInput) {
    dateInput.setAttribute('min', new Date().toISOString().split('T')[0]);
  }

  const form       = document.getElementById('bookingForm');
  const status     = document.getElementById('bookingStatus');
  const submitBtn  = document.getElementById('bookingSubmit');
  const submitText = document.getElementById('submitText');

  if (!form) return;

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    /* ── Validate services ── */
    const checked = form.querySelectorAll('input[name="services[]"]:checked');
    if (checked.length === 0) {
      showStatus('err', '❌ Please select at least one service (Photography, Videography, Drone, or Album).');
      return;
    }

    /* ── Loading state ── */
    submitBtn.disabled = true;
    submitText.textContent = 'SUBMITTING…';

    const fd = new FormData(form);

    try {
      const res  = await fetch('php/booking.php', { method: 'POST', body: fd });
      const data = await res.json();

      if (data.success) {
        const phone = fd.get('client_phone') || '';
        const rawDate = fd.get('event_date') || '';
        const date = rawDate
          ? new Date(rawDate).toLocaleDateString('en-PK', { year: 'numeric', month: 'long', day: 'numeric' })
          : '';

        showStatus('ok',
          `✅ <strong>Booking request submitted successfully!</strong><br/>
           Reference: <strong>${data.booking_ref || ''}</strong><br/>
           We will call <strong>${phone}</strong> within 24 hours to confirm your
           <strong>${date}</strong> booking.`
        );
        form.reset();
        submitText.textContent = 'REQUEST SUBMITTED ✓';

      } else {
        throw new Error(data.message || 'Something went wrong. Please try again.');
      }

    } catch (err) {
      showStatus('err', `❌ ${err.message} — or <a href="https://wa.me/92XXXXXXXXXX" target="_blank">WhatsApp us directly</a>.`);
      submitBtn.disabled = false;
      submitText.textContent = 'SUBMIT BOOKING REQUEST';
    }
  });

  function showStatus(type, html) {
    if (!status) return;
    status.className = 'booking-status ' + type;
    status.innerHTML = html;
    status.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

});
