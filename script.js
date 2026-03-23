/* ============================================================
   Bangalore Smiles Dental Care – Interactive UI Script
   ============================================================ */

'use strict';

// ============ Navbar scroll behaviour ============
const navbar = document.getElementById('navbar');
let lastScroll = 0;

const handleNavbarScroll = () => {
  const currentScroll = window.scrollY;
  if (currentScroll > 40) {
    navbar.classList.add('scrolled');
  } else {
    navbar.classList.remove('scrolled');
  }
  lastScroll = currentScroll;
};

window.addEventListener('scroll', handleNavbarScroll, { passive: true });
handleNavbarScroll();

// ============ Mobile hamburger menu ============
const hamburger = document.getElementById('hamburger');
const navLinks = document.getElementById('navLinks');

hamburger.addEventListener('click', () => {
  const isOpen = navLinks.classList.toggle('open');
  hamburger.classList.toggle('open', isOpen);
  hamburger.setAttribute('aria-expanded', isOpen.toString());
  document.body.style.overflow = isOpen ? 'hidden' : '';
});

// Close nav when a link is clicked
navLinks.querySelectorAll('a').forEach(link => {
  link.addEventListener('click', () => {
    navLinks.classList.remove('open');
    hamburger.classList.remove('open');
    hamburger.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  });
});

// ============ Services tabs ============
const tabs = document.querySelectorAll('.svc-tab');
const panels = document.querySelectorAll('.svc-panel');

tabs.forEach(tab => {
  tab.addEventListener('click', () => {
    const targetTab = tab.dataset.tab;

    tabs.forEach(t => {
      t.classList.remove('active');
      t.setAttribute('aria-selected', 'false');
    });
    panels.forEach(p => p.classList.remove('active'));

    tab.classList.add('active');
    tab.setAttribute('aria-selected', 'true');

    const targetPanel = document.getElementById('panel-' + targetTab);
    if (targetPanel) targetPanel.classList.add('active');
  });
});

// ============ Scroll reveal animations ============
const revealObserver = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        revealObserver.unobserve(entry.target);
      }
    });
  },
  { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
);

// Add reveal class to sections and key elements
const revealTargets = [
  '.trust-item',
  '.about-content',
  '.about-gallery',
  '.svc-panel-intro',
  '.svc-items-grid',
  '.review-card',
  '.doctor-content',
  '.doctor-img-wrap',
  '.invisalign-content',
  '.invisalign-visual',
  '.contact-info',
  '.booking-form-wrap',
  '.gallery-strip-item',
  '.section-header',
  '.reviews-summary',
  '.summary-stat',
];

revealTargets.forEach(selector => {
  document.querySelectorAll(selector).forEach((el, i) => {
    el.classList.add('reveal');
    // Stagger delay for grid items
    if (['trust-item', 'review-card', 'svc-item', 'summary-stat', 'gallery-strip-item'].some(c => el.classList.contains(c))) {
      el.style.transitionDelay = `${i * 0.08}s`;
    }
    revealObserver.observe(el);
  });
});

// ============ Sticky mobile CTA ============
const stickyCta = document.getElementById('stickyCta');
let stickyCTAObserver = null;

const hero = document.getElementById('home');
if (hero && stickyCta) {
  stickyCTAObserver = new IntersectionObserver(
    ([entry]) => {
      stickyCta.classList.toggle('visible', !entry.isIntersecting);
      stickyCta.setAttribute('aria-hidden', entry.isIntersecting.toString());
    },
    { threshold: 0 }
  );
  stickyCTAObserver.observe(hero);
}

// ============ Booking form ============
const bookingForm = document.getElementById('bookingForm');
const formSuccess = document.getElementById('formSuccess');

if (bookingForm && formSuccess) {
  // Set min date for date picker to today
  const dateInput = document.getElementById('preferredDate');
  if (dateInput) {
    const today = new Date().toISOString().split('T')[0];
    dateInput.setAttribute('min', today);
  }

  bookingForm.addEventListener('submit', (e) => {
    e.preventDefault();

    const nameInput = document.getElementById('patientName');
    const phoneInput = document.getElementById('patientPhone');

    let isValid = true;

    if (!nameInput.value.trim()) {
      nameInput.style.borderColor = '#E53E3E';
      nameInput.focus();
      isValid = false;
    } else {
      nameInput.style.borderColor = '';
    }

    if (!phoneInput.value.trim() || !/^[\d\s\+\-\(\)]{7,}$/.test(phoneInput.value.trim())) {
      phoneInput.style.borderColor = '#E53E3E';
      if (isValid) phoneInput.focus();
      isValid = false;
    } else {
      phoneInput.style.borderColor = '';
    }

    if (!isValid) return;

    const submitBtn = document.getElementById('submitBooking');
    submitBtn.textContent = 'Sending…';
    submitBtn.disabled = true;

    setTimeout(() => {
      bookingForm.style.display = 'none';
      formSuccess.hidden = false;
      formSuccess.style.display = 'flex';
      formSuccess.style.flexDirection = 'column';
    }, 800);
  });

  // Live validation reset
  bookingForm.querySelectorAll('input, select, textarea').forEach(input => {
    input.addEventListener('input', () => { input.style.borderColor = ''; });
  });
}

// ============ Smooth scroll for anchor links ============
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    const href = this.getAttribute('href');
    if (href === '#') return;

    const target = document.querySelector(href);
    if (target) {
      e.preventDefault();
      const offset = 80; // navbar height
      const top = target.getBoundingClientRect().top + window.scrollY - offset;
      window.scrollTo({ top, behavior: 'smooth' });
    }
  });
});

// ============ Gallery image loading shimmer ============
document.querySelectorAll('img[loading="lazy"]').forEach(img => {
  img.addEventListener('load', function () {
    this.style.opacity = '1';
  });
  img.style.opacity = '0';
  img.style.transition = 'opacity 0.4s ease';
  if (img.complete) img.style.opacity = '1';
});

// ============ Active nav highlight on scroll ============
const sections = document.querySelectorAll('section[id]');
const navAnchors = document.querySelectorAll('.nav-links a');

const sectionObserver = new IntersectionObserver(
  (entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const id = entry.target.id;
        navAnchors.forEach(a => {
          a.style.color = a.getAttribute('href') === '#' + id ? 'var(--charcoal)' : '';
        });
      }
    });
  },
  { threshold: 0.4, rootMargin: '-72px 0px 0px 0px' }
);

sections.forEach(section => sectionObserver.observe(section));

// ============ Services tab keyboard navigation ============
const tabList = document.getElementById('servicesTabs');
if (tabList) {
  tabList.addEventListener('keydown', (e) => {
    const allTabs = [...tabList.querySelectorAll('.svc-tab')];
    const currentIdx = allTabs.indexOf(document.activeElement);
    let nextIdx;

    if (e.key === 'ArrowRight') {
      nextIdx = (currentIdx + 1) % allTabs.length;
      allTabs[nextIdx].focus();
      allTabs[nextIdx].click();
    } else if (e.key === 'ArrowLeft') {
      nextIdx = (currentIdx - 1 + allTabs.length) % allTabs.length;
      allTabs[nextIdx].focus();
      allTabs[nextIdx].click();
    }
  });
}

console.log('Bangalore Smiles Dental Care — website loaded ✓');
