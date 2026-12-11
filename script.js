const body = document.body;
const header = document.querySelector('[data-header]');
const menuToggle = document.querySelector('[data-menu-toggle]');
const nav = document.querySelector('[data-nav]');

const closeMenu = () => {
  if (!nav || !menuToggle) return;
  nav.classList.remove('is-open');
  menuToggle.setAttribute('aria-expanded', 'false');
  body.classList.remove('menu-open');
};

if (menuToggle && nav) {
  menuToggle.addEventListener('click', () => {
    const open = nav.classList.toggle('is-open');
    menuToggle.setAttribute('aria-expanded', String(open));
    body.classList.toggle('menu-open', open);
  });
  nav.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeMenu));
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeMenu();
  });
}

const updateHeader = () => {
  if (header) header.classList.toggle('is-scrolled', window.scrollY > 14);
};
window.addEventListener('scroll', updateHeader, { passive: true });
updateHeader();

const revealItems = document.querySelectorAll('[data-reveal]');
if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
  const observer = new IntersectionObserver((entries, currentObserver) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        currentObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -35px' });
  revealItems.forEach((item) => observer.observe(item));
} else {
  revealItems.forEach((item) => item.classList.add('is-visible'));
}

const track = document.querySelector('[data-testimonial-track]');
const cards = track ? Array.from(track.children) : [];
const prev = document.querySelector('[data-testimonial-prev]');
const next = document.querySelector('[data-testimonial-next]');
const dots = document.querySelector('[data-testimonial-dots]');
let testimonialIndex = 0;

const visibleCards = () => window.matchMedia('(max-width: 760px)').matches ? 1 : (window.matchMedia('(max-width: 1020px)').matches ? 2 : 3);
const maxIndex = () => Math.max(0, cards.length - visibleCards());

const renderDots = () => {
  if (!dots) return;
  dots.innerHTML = '';
  const total = maxIndex() + 1;
  for (let i = 0; i < total; i += 1) {
    const dot = document.createElement('button');
    dot.type = 'button';
    dot.setAttribute('aria-label', `Show testimonial group ${i + 1}`);
    dot.addEventListener('click', () => { testimonialIndex = i; renderTestimonials(); });
    dots.appendChild(dot);
  }
};

const renderTestimonials = () => {
  if (!track || cards.length === 0) return;
  testimonialIndex = Math.min(testimonialIndex, maxIndex());
  const gap = 18;
  const cardWidth = cards[0].getBoundingClientRect().width;
  track.style.transform = `translateX(-${testimonialIndex * (cardWidth + gap)}px)`;
  if (dots) Array.from(dots.children).forEach((dot, index) => dot.classList.toggle('is-active', index === testimonialIndex));
};

prev?.addEventListener('click', () => { testimonialIndex = Math.max(0, testimonialIndex - 1); renderTestimonials(); });
next?.addEventListener('click', () => { testimonialIndex = Math.min(maxIndex(), testimonialIndex + 1); renderTestimonials(); });
window.addEventListener('resize', () => { renderDots(); renderTestimonials(); });
renderDots();
renderTestimonials();

const reviewCarousel = document.querySelector('[data-review-carousel]');
const reviewTrack = document.querySelector('[data-review-track]');
const reviewCards = reviewTrack ? Array.from(reviewTrack.children) : [];
const reviewPrev = document.querySelector('[data-review-prev]');
const reviewNext = document.querySelector('[data-review-next]');
const reviewDots = document.querySelector('[data-review-dots]');
let reviewIndex = 0;
let reviewTimer;
let reviewPaused = false;

const reviewVisibleCards = () => window.matchMedia('(max-width: 760px)').matches ? 1 : (window.matchMedia('(max-width: 1020px)').matches ? 2 : 3);
const reviewMaxIndex = () => Math.max(0, reviewCards.length - reviewVisibleCards());

const renderReviewDots = () => {
  if (!reviewDots) return;
  reviewDots.innerHTML = '';
  for (let i = 0; i <= reviewMaxIndex(); i += 1) {
    const dot = document.createElement('button');
    dot.type = 'button';
    dot.setAttribute('aria-label', `Show Google review group ${i + 1}`);
    dot.addEventListener('click', () => { reviewIndex = i; renderReviews(); restartReviewTimer(); });
    reviewDots.appendChild(dot);
  }
};

const renderReviews = () => {
  if (!reviewTrack || reviewCards.length === 0) return;
  reviewIndex = Math.min(reviewIndex, reviewMaxIndex());
  const gap = parseFloat(getComputedStyle(reviewTrack).columnGap) || 18;
  const cardWidth = reviewCards[0].getBoundingClientRect().width;
  reviewTrack.style.transform = `translateX(-${reviewIndex * (cardWidth + gap)}px)`;
  if (reviewDots) Array.from(reviewDots.children).forEach((dot, index) => dot.classList.toggle('is-active', index === reviewIndex));
};

const stopReviewTimer = () => { if (reviewTimer) window.clearInterval(reviewTimer); };
const startReviewTimer = () => {
  stopReviewTimer();
  if (!reviewCarousel || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  reviewTimer = window.setInterval(() => {
    if (reviewPaused) return;
    reviewIndex = reviewIndex >= reviewMaxIndex() ? 0 : reviewIndex + 1;
    renderReviews();
  }, 4200);
};
const restartReviewTimer = () => { stopReviewTimer(); startReviewTimer(); };

if (reviewCarousel && reviewTrack && reviewCards.length) {
  reviewCarousel.addEventListener('mouseenter', () => { reviewPaused = true; });
  reviewCarousel.addEventListener('mouseleave', () => { reviewPaused = false; });
  reviewCarousel.addEventListener('focusin', () => { reviewPaused = true; });
  reviewCarousel.addEventListener('focusout', (event) => {
    if (!reviewCarousel.contains(event.relatedTarget)) reviewPaused = false;
  });
  reviewPrev?.addEventListener('click', () => { reviewIndex = reviewIndex <= 0 ? reviewMaxIndex() : reviewIndex - 1; renderReviews(); restartReviewTimer(); });
  reviewNext?.addEventListener('click', () => { reviewIndex = reviewIndex >= reviewMaxIndex() ? 0 : reviewIndex + 1; renderReviews(); restartReviewTimer(); });
  window.addEventListener('resize', () => { renderReviewDots(); renderReviews(); });
  renderReviewDots();
  renderReviews();
  startReviewTimer();
}

/* Homepage Google-style review carousel */
const homeReviewCarousel = document.querySelector('[data-home-review-carousel]');
const homeReviewTrack = document.querySelector('[data-home-review-track]');
const homeReviewCards = homeReviewTrack ? Array.from(homeReviewTrack.children) : [];
const homeReviewPrev = document.querySelector('[data-home-review-prev]');
const homeReviewNext = document.querySelector('[data-home-review-next]');
let homeReviewIndex = 0;
let homeReviewTimer;
let homeReviewPaused = false;

const homeReviewVisibleCards = () => {
  if (window.matchMedia('(max-width: 760px)').matches) return 1;
  if (window.matchMedia('(max-width: 1020px)').matches) return 2;
  return 3;
};
const homeReviewMaxIndex = () => Math.max(0, homeReviewCards.length - homeReviewVisibleCards());
const shuffleHomeReviews = () => {
  for (let i = homeReviewCards.length - 1; i > 0; i -= 1) {
    const j = Math.floor(Math.random() * (i + 1));
    [homeReviewCards[i], homeReviewCards[j]] = [homeReviewCards[j], homeReviewCards[i]];
  }
  homeReviewCards.forEach((card) => homeReviewTrack?.appendChild(card));
};
const renderHomeReviews = () => {
  if (!homeReviewTrack || homeReviewCards.length === 0) return;
  homeReviewIndex = Math.min(homeReviewIndex, homeReviewMaxIndex());
  const gap = parseFloat(getComputedStyle(homeReviewTrack).columnGap) || 18;
  const cardWidth = homeReviewCards[0].getBoundingClientRect().width;
  homeReviewTrack.style.transform = `translateX(-${homeReviewIndex * (cardWidth + gap)}px)`;
};
const stopHomeReviewTimer = () => {
  if (homeReviewTimer) window.clearInterval(homeReviewTimer);
};
const startHomeReviewTimer = () => {
  stopHomeReviewTimer();
  if (!homeReviewCarousel || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  homeReviewTimer = window.setInterval(() => {
    if (homeReviewPaused || homeReviewMaxIndex() === 0) return;
    homeReviewIndex = homeReviewIndex >= homeReviewMaxIndex() ? 0 : homeReviewIndex + 1;
    renderHomeReviews();
  }, 4600);
};

if (homeReviewCarousel && homeReviewTrack && homeReviewCards.length) {
  shuffleHomeReviews();
  homeReviewIndex = Math.floor(Math.random() * (homeReviewMaxIndex() + 1));
  homeReviewCarousel.addEventListener('mouseenter', () => { homeReviewPaused = true; });
  homeReviewCarousel.addEventListener('mouseleave', () => { homeReviewPaused = false; });
  homeReviewCarousel.addEventListener('focusin', () => { homeReviewPaused = true; });
  homeReviewCarousel.addEventListener('focusout', (event) => {
    if (!homeReviewCarousel.contains(event.relatedTarget)) homeReviewPaused = false;
  });
  homeReviewPrev?.addEventListener('click', () => {
    homeReviewIndex = homeReviewIndex <= 0 ? homeReviewMaxIndex() : homeReviewIndex - 1;
    renderHomeReviews();
    startHomeReviewTimer();
  });
  homeReviewNext?.addEventListener('click', () => {
    homeReviewIndex = homeReviewIndex >= homeReviewMaxIndex() ? 0 : homeReviewIndex + 1;
    renderHomeReviews();
    startHomeReviewTimer();
  });
  window.addEventListener('resize', renderHomeReviews);
  renderHomeReviews();
  startHomeReviewTimer();
}
