(() => {
  'use strict';
  const nav = document.getElementById('ph-nav');
  const menuButton = document.querySelector('.ph-menu-toggle');
  const dropdowns = Array.from(document.querySelectorAll('.ph-dropdown'));
  function closeMenus() {
    dropdowns.forEach(item => { item.open = false; });
    nav?.classList.remove('is-open');
    menuButton?.setAttribute('aria-expanded', 'false');
  }
  menuButton?.addEventListener('click', () => {
    const open = nav.classList.toggle('is-open');
    menuButton.setAttribute('aria-expanded', String(open));
  });
  dropdowns.forEach(item => item.addEventListener('toggle', () => {
    if (item.open) dropdowns.forEach(other => { if (other !== item) other.open = false; });
  }));
  document.addEventListener('click', event => {
    if (!event.target.closest('.ph-header')) closeMenus();
    const opener = event.target.closest('[data-open]');
    if (opener) {
      event.preventDefault();
      const dialog = document.getElementById(opener.dataset.open);
      if (dialog && !dialog.open) dialog.showModal();
    }
    if (event.target.closest('[data-close]')) event.target.closest('dialog').close();
  });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape') closeMenus();
  });
  document.querySelectorAll('dialog').forEach(dialog => dialog.addEventListener('click', event => {
    const bounds = dialog.getBoundingClientRect();
    if (event.target === dialog && (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom)) dialog.close();
  }));
  document.getElementById('ph-search').querySelector('form').addEventListener('submit', event => {
    const input = document.getElementById('ph-keyword');
    input.value = input.value.trim();
    if (!input.value) { event.preventDefault(); input.focus(); }
  });
  const form = document.getElementById('ph-feedback-form');
  form.addEventListener('submit', async event => {
    event.preventDefault();
    const button = form.querySelector('[type="submit"]');
    const status = document.getElementById('ph-form-status');
    button.disabled = true;
    status.textContent = 'Mengirim…';
    try {
      const response = await fetch(form.action, {
        method: 'POST', body: new FormData(form), credentials: 'same-origin',
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
      });
      const result = await response.json();
      if (!response.ok || result.status !== 'success') {
        throw new Error(result.message || 'Pesan belum terkirim. Silakan coba lagi.');
      }
      status.textContent = result.message;
      form.reset();
    } catch (error) {
      status.textContent = error instanceof SyntaxError ? 'Pesan belum terkirim. Muat ulang halaman lalu coba lagi.' : error.message;
    } finally { button.disabled = false; }
  });
})();

(() => {
  const carousel = document.querySelector('.ph-hero[aria-roledescription="carousel"]');
  if (!carousel) return;
  const slides = [...carousel.querySelectorAll('.ph-slide')];
  const dots = [...carousel.querySelectorAll('[data-slide-to]')];
  const pause = carousel.querySelector('[data-slide-pause]');
  const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
  let index = 0, paused = reducedMotion.matches, hovering = false, focused = false, timer;
  function schedule() {
    clearInterval(timer);
    if (!paused && !hovering && !focused && !document.hidden)
      timer = setInterval(() => show(index + 1), 6000);
  }
  function show(next) {
    index = (next + slides.length) % slides.length;
    slides.forEach((slide, i) => { slide.hidden = i !== index; });
    dots.forEach((dot, i) => dot.setAttribute('aria-pressed', String(i === index)));
    schedule();
  }
  function updatePause() {
    pause.textContent = paused ? 'Putar' : 'Jeda';
    pause.setAttribute('aria-label', paused ? 'Putar pergantian slide' : 'Jeda pergantian slide');
    schedule();
  }
  carousel.querySelector('.ph-carousel-controls').hidden = false;
  carousel.querySelector('[data-slide-prev]').addEventListener('click', () => show(index - 1));
  carousel.querySelector('[data-slide-next]').addEventListener('click', () => show(index + 1));
  dots.forEach((dot, i) => dot.addEventListener('click', () => show(i)));
  pause.addEventListener('click', () => { paused = !paused; updatePause(); });
  carousel.addEventListener('mouseenter', () => { hovering = true; schedule(); });
  carousel.addEventListener('mouseleave', () => { hovering = false; schedule(); });
  carousel.addEventListener('focusin', () => { focused = true; schedule(); });
  carousel.addEventListener('focusout', event => { focused = carousel.contains(event.relatedTarget); schedule(); });
  carousel.addEventListener('keydown', event => {
    if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') {
      event.preventDefault(); show(index + (event.key === 'ArrowRight' ? 1 : -1));
    }
  });
  let touchX;
  carousel.addEventListener('touchstart', event => { touchX = event.touches[0].clientX; }, { passive: true });
  carousel.addEventListener('touchend', event => {
    if (touchX === undefined) return;
    const delta = event.changedTouches[0].clientX - touchX;
    if (Math.abs(delta) > 50) show(index + (delta < 0 ? 1 : -1));
    touchX = undefined;
  }, { passive: true });
  document.addEventListener('visibilitychange', schedule);
  reducedMotion.addEventListener('change', event => { if (event.matches) { paused = true; updatePause(); } });
  updatePause();
})();
