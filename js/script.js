// ─── Nav scroll ───
const nav = document.getElementById('mainNav');
if (nav) window.addEventListener('scroll', () => nav.classList.toggle('scrolled', window.scrollY > 40));

// ─── Mobile nav ───
const burger = document.getElementById('navBurger');
const mobileNav = document.getElementById('mobileNav');
const mobileClose = document.getElementById('mobileClose');
if (burger && mobileNav) {
  burger.addEventListener('click', () => mobileNav.classList.add('open'));
  mobileClose?.addEventListener('click', () => mobileNav.classList.remove('open'));
  mobileNav.querySelectorAll('.nav__link').forEach(l => l.addEventListener('click', () => mobileNav.classList.remove('open')));
}

// ─── Active nav link ───
const page = location.pathname.split('/').pop() || 'index.html';
document.querySelectorAll('.nav__link[data-page]').forEach(l => {
  if (l.dataset.page === page) l.classList.add('active');
});

// ─── Lead modal ───
const overlay = document.getElementById('leadModal');
const modalClose = document.getElementById('modalClose');
const modalTitle = document.getElementById('modalTitle');

document.querySelectorAll('[data-modal="lead"]').forEach(btn => {
  btn.addEventListener('click', () => {
    if (modalTitle && btn.dataset.context) modalTitle.textContent = btn.dataset.context;
    overlay?.classList.add('open');
    document.body.style.overflow = 'hidden';
  });
});
function closeModal() {
  overlay?.classList.remove('open');
  document.body.style.overflow = '';
}
modalClose?.addEventListener('click', closeModal);
overlay?.addEventListener('click', e => { if (e.target === overlay) closeModal(); });
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

// ─── Lead form ───
const leadForm = document.getElementById('leadForm');
const successMsg = document.getElementById('successMessage');
const formContent = document.getElementById('formContent');
if (leadForm) {
  leadForm.addEventListener('submit', e => {
    e.preventDefault();
    const name = document.getElementById('formName');
    const email = document.getElementById('formEmail');
    const phone = document.getElementById('formPhone');
    const consent = document.getElementById('formConsent');
    if (!name?.value.trim() || !email?.value.trim() || !phone?.value.trim()) {
      alert('Please fill in all required fields.'); return;
    }
    if (!consent?.checked) { alert('Please agree to the Privacy Policy and Terms.'); return; }
    if (formContent) formContent.style.display = 'none';
    if (successMsg) successMsg.style.display = 'block';
  });
}

// ─── Cookie banner ───
const cookieBanner = document.getElementById('cookieBanner');
const COOKIE_KEY = 'll_cookie_consent';
if (cookieBanner && !localStorage.getItem(COOKIE_KEY)) cookieBanner.classList.add('show');
document.getElementById('cookieAccept')?.addEventListener('click', () => {
  localStorage.setItem(COOKIE_KEY, 'accepted');
  cookieBanner?.classList.remove('show');
});
document.getElementById('cookieDecline')?.addEventListener('click', () => {
  localStorage.setItem(COOKIE_KEY, 'declined');
  cookieBanner?.classList.remove('show');
});

// ─── Fade-up animations ───
const observer = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add('visible'); observer.unobserve(e.target); }
  });
}, { threshold: 0.12 });
document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

// ─── Testimonial slider ───
const slides = document.querySelectorAll('.testimonial-slide');
const dots = document.querySelectorAll('.testimonial-dot');
let currentSlide = 0;
function showSlide(n) {
  slides.forEach((s, i) => s.classList.toggle('active', i === n));
  dots.forEach((d, i) => d.classList.toggle('active', i === n));
  currentSlide = n;
}
dots.forEach((dot, i) => dot.addEventListener('click', () => showSlide(i)));
if (slides.length) {
  showSlide(0);
  setInterval(() => showSlide((currentSlide + 1) % slides.length), 5000);
}

// ─── FAQ accordion ───
document.querySelectorAll('.faq-question').forEach(q => {
  q.addEventListener('click', () => {
    const answer = q.nextElementSibling;
    const isOpen = q.classList.contains('open');
    document.querySelectorAll('.faq-question.open').forEach(openQ => {
      openQ.classList.remove('open');
      openQ.nextElementSibling.style.display = 'none';
    });
    if (!isOpen) {
      q.classList.add('open');
      answer.style.display = 'block';
    }
  });
});
