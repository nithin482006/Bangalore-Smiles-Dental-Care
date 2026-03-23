/* ============================================================
   Bangalore Smiles Dental Care – Main Script
   ============================================================ */

'use strict';

// ──────────────────────────────────────────────
// 1. NAVBAR: scroll shrink + hamburger menu
// ──────────────────────────────────────────────
(function initNavbar() {
  const navbar     = document.getElementById('navbar');
  const hamburger  = document.getElementById('hamburger');
  const navLinks   = document.getElementById('navLinks');
  const backdrop   = document.getElementById('navBackdrop');

  // Shrink on scroll
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 60);
  }, { passive: true });

  // Hamburger toggle
  function openMenu() {
    hamburger.classList.add('open');
    navLinks.classList.add('open');
    backdrop.classList.add('active');
    hamburger.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  }
  function closeMenu() {
    hamburger.classList.remove('open');
    navLinks.classList.remove('open');
    backdrop.classList.remove('active');
    hamburger.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }

  hamburger.addEventListener('click', () => {
    hamburger.classList.contains('open') ? closeMenu() : openMenu();
  });

  // Close on backdrop click
  backdrop?.addEventListener('click', closeMenu);

  // Close on ESC
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeMenu(); });

  // Close when a nav link is clicked
  navLinks.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', closeMenu);
  });
})();

// ──────────────────────────────────────────────
// 2. STICKY CTA visibility
// ──────────────────────────────────────────────
(function initStickyCta() {
  const cta = document.getElementById('stickyCta');
  if (!cta) return;
  const observer = new IntersectionObserver(([e]) => {
    cta.style.transform = e.isIntersecting ? 'translateY(100%)' : 'translateY(0)';
  }, { threshold: 0.5 });
  const hero = document.querySelector('.hero');
  if (hero) observer.observe(hero);
})();

// ──────────────────────────────────────────────
// 3. SERVICES TABS
// ──────────────────────────────────────────────
(function initServicesTabs() {
  const tabs   = document.querySelectorAll('.svc-tab');
  const panels = document.querySelectorAll('.svc-panel');
  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      const target = tab.dataset.tab;
      tabs.forEach(t => { t.classList.remove('active'); t.setAttribute('aria-selected', 'false'); });
      panels.forEach(p => p.classList.remove('active'));
      tab.classList.add('active');
      tab.setAttribute('aria-selected', 'true');
      document.getElementById('panel-' + target)?.classList.add('active');
    });
  });
})();

// ──────────────────────────────────────────────
// 4. TESTIMONIALS CAROUSEL
// ──────────────────────────────────────────────
(function initCarousel() {
  const track  = document.getElementById('reviewsTrack');
  const prevBtn= document.getElementById('prevReview');
  const nextBtn= document.getElementById('nextReview');
  if (!track || !prevBtn || !nextBtn) return;

  let current = 0;
  const cards = track.children;

  function goTo(n) {
    current = (n + cards.length) % cards.length;
    track.style.transform = `translateX(-${current * 100}%)`;
  }
  prevBtn.addEventListener('click', () => goTo(current - 1));
  nextBtn.addEventListener('click', () => goTo(current + 1));

  // Auto-advance every 5s
  let auto = setInterval(() => goTo(current + 1), 5000);
  track.addEventListener('mouseenter', () => clearInterval(auto));
  track.addEventListener('mouseleave', () => { auto = setInterval(() => goTo(current + 1), 5000); });
})();

// ──────────────────────────────────────────────
// 5. BOOKING FORM: date min + slot loader + submit
// ──────────────────────────────────────────────
(function initBookingForm() {
  const form         = document.getElementById('bookingForm');
  const dateInput    = document.getElementById('preferredDate');
  const timeSelect   = document.getElementById('preferredTime');
  const submitBtn    = document.getElementById('submitBooking');
  const successDiv   = document.getElementById('formSuccess');
  const successMsg   = document.getElementById('successMessage');
  const waLink       = document.getElementById('successWhatsApp');

  if (!form) return;

  // Block past dates
  dateInput.min = new Date().toISOString().split('T')[0];

  // Sunday (0) = closed; set max +90 days
  const maxDate = new Date();
  maxDate.setDate(maxDate.getDate() + 90);
  dateInput.max = maxDate.toISOString().split('T')[0];

  // Load available slots when date changes
  dateInput.addEventListener('change', async () => {
    const date = dateInput.value;
    if (!date) return;

    timeSelect.innerHTML = '<option value="">Loading available times…</option>';
    timeSelect.disabled = true;

    try {
      const res  = await fetch(`backend/available_slots.php?date=${encodeURIComponent(date)}`);
      const data = await res.json();

      if (!data.success) {
        timeSelect.innerHTML = '<option value="">Could not load slots</option>';
        timeSelect.disabled = false;
        return;
      }

      const day = new Date(date + 'T00:00:00').getDay();
      if (day === 0) {
        timeSelect.innerHTML = '<option value="">Closed on Sundays – please choose another day</option>';
        return;
      }

      timeSelect.innerHTML = '<option value="">Select a time slot</option>';
      let hasAvailable = false;
      data.slots.forEach(slot => {
        const opt = document.createElement('option');
        opt.value = slot.value;
        if (!slot.available) {
          opt.disabled = true;
          opt.textContent = `${slot.label} – ${slot.reason === 'fully_booked' ? 'Full' : 'Past'}`;
        } else {
          opt.textContent = slot.label;
          hasAvailable = true;
        }
        timeSelect.appendChild(opt);
      });
      if (!hasAvailable) {
        timeSelect.innerHTML = '<option value="">No slots available – try another date</option>';
      }
      timeSelect.disabled = false;
    } catch {
      timeSelect.innerHTML = '<option value="">Error loading slots – please call us</option>';
      timeSelect.disabled = false;
    }
  });

  // Form submission
  form.addEventListener('submit', async e => {
    e.preventDefault();
    const btn = submitBtn;
    btn.disabled = true;
    btn.textContent = 'Sending…';

    try {
      const fd  = new FormData(form);
      const res = await fetch('backend/book.php', { method: 'POST', body: fd });
      const data= await res.json();

      if (data.success) {
        form.hidden = true;
        successDiv.hidden = false;
        if (successMsg) successMsg.textContent = data.message;
        if (waLink && data.whatsapp) {
          waLink.href = data.whatsapp;
          waLink.hidden = false;
        }
        successDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      } else {
        showFormError(data.message || 'Please check your details and try again.');
        btn.disabled = false;
        btn.textContent = 'Request Appointment';
      }
    } catch {
      showFormError('Network error. Please call us directly.');
      btn.disabled = false;
      btn.textContent = 'Request Appointment';
    }
  });

  function showFormError(msg) {
    let el = form.querySelector('.form-api-error');
    if (!el) { el = document.createElement('p'); el.className = 'form-api-error'; form.prepend(el); }
    el.textContent = '⚠ ' + msg;
    el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }
})();

// ──────────────────────────────────────────────
// 6. WHATSAPP FAB: delayed tooltip
// ──────────────────────────────────────────────
(function initWhatsAppFab() {
  const fab = document.getElementById('whatsappFab');
  if (!fab) return;
  setTimeout(() => fab.classList.add('show-tooltip'), 6000);
  fab.addEventListener('mouseenter', () => fab.classList.add('show-tooltip'));
})();

// ──────────────────────────────────────────────
// 7. SCROLL-REVEAL
// ──────────────────────────────────────────────
(function initScrollReveal() {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('revealed');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

  document.querySelectorAll('[data-reveal]').forEach(el => observer.observe(el));
})();

// ──────────────────────────────────────────────
// 8. SMOOTH SCROLL for anchor links
// ──────────────────────────────────────────────
document.querySelectorAll('a[href^="#"]').forEach(link => {
  link.addEventListener('click', e => {
    const target = document.querySelector(link.getAttribute('href'));
    if (target) {
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  });
});
