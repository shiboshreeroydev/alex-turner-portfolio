// Alex Turner Portfolio — front-end interactions (vanilla JS, no build step).
(function () {
  'use strict';

  /* ---------- Toaster (AngularJS-style, top-right) ---------- */
  window.showToast = function (message, type) {
    var box = document.getElementById('toast-box');
    if (!box || !message) return;
    var toast = document.createElement('div');
    toast.className = 'toast' + (type === 'error' ? ' error' : '');
    toast.setAttribute('role', 'status');
    var icon = document.createElement('i');
    icon.className = type === 'error' ? 'fa-solid fa-circle-exclamation text-red-400'
                                      : 'fa-solid fa-circle-check text-green-400';
    var text = document.createElement('span');
    text.textContent = message;
    var close = document.createElement('button');
    close.className = 'toast-close';
    close.setAttribute('aria-label', 'Dismiss notification');
    close.innerHTML = '<i class="fa-solid fa-xmark"></i>';
    close.addEventListener('click', function () { dismiss(); });
    toast.appendChild(icon); toast.appendChild(text); toast.appendChild(close);
    box.appendChild(toast);
    requestAnimationFrame(function () { toast.classList.add('show'); });
    var timer = setTimeout(dismiss, 5200);
    function dismiss() {
      clearTimeout(timer);
      toast.classList.remove('show');
      setTimeout(function () { toast.remove(); }, 500);
    }
  };
  if (window.__flashToast) showToast(window.__flashToast, 'success');
  if (window.__flashError) showToast(window.__flashError, 'error');

  /* ---------- Mobile menu ---------- */
  var menuBtn = document.getElementById('menu-btn');
  var menu = document.getElementById('mobile-menu');
  var menuClose = document.getElementById('menu-close');
  function toggleMenu(open) {
    if (!menu) return;
    menu.classList.toggle('hidden', !open);
    menu.classList.toggle('flex', open);
    if (menuBtn) menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    document.body.style.overflow = open ? 'hidden' : '';
  }
  if (menuBtn) menuBtn.addEventListener('click', function () { toggleMenu(true); });
  if (menuClose) menuClose.addEventListener('click', function () { toggleMenu(false); });
  document.querySelectorAll('.mobile-link').forEach(function (a) {
    a.addEventListener('click', function () { toggleMenu(false); });
  });

  /* ---------- Scroll reveal ---------- */
  var revealEls = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          var delay = parseInt(entry.target.getAttribute('data-delay') || '0', 10);
          setTimeout(function () { entry.target.classList.add('in'); }, delay);
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
    revealEls.forEach(function (el) { io.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add('in'); });
  }

  /* ---------- Hero eyes follow the mouse ---------- */
  var pupils = document.querySelectorAll('[data-pupil]');
  var character = document.querySelector('.hero-character');
  if (pupils.length && character && window.matchMedia('(pointer:fine)').matches) {
    document.addEventListener('mousemove', function (e) {
      var r = character.getBoundingClientRect();
      var cx = r.left + r.width / 2, cy = r.top + r.height / 2;
      var dx = (e.clientX - cx) / window.innerWidth;
      var dy = (e.clientY - cy) / window.innerHeight;
      var mx = Math.max(-13, Math.min(13, dx * 34));
      var my = Math.max(-9, Math.min(9, dy * 26));
      pupils.forEach(function (p) {
        p.setAttribute('transform', 'translate(' + mx.toFixed(1) + ' ' + my.toFixed(1) + ')');
      });
    });
  }

  /* ---------- ABOUT ME outline fills white on scroll ---------- */
  var aboutHeading = document.getElementById('about-heading');
  function updateAboutFill() {
    if (!aboutHeading) return;
    var r = aboutHeading.getBoundingClientRect();
    var vh = window.innerHeight;
    var progress = (vh * 0.92 - r.top) / (vh * 0.55);
    progress = Math.max(0, Math.min(1, progress));
    aboutHeading.style.backgroundSize = '100% ' + (progress * 100).toFixed(1) + '%';
  }

  /* ---------- Sticky project cards scale as the next covers them ---------- */
  var cards = Array.prototype.slice.call(document.querySelectorAll('.project-card'));
  function updateCards() {
    cards.forEach(function (card, i) {
      var next = cards[i + 1];
      if (!next) { card.style.transform = ''; card.style.filter = ''; return; }
      var r = next.getBoundingClientRect();
      var vh = window.innerHeight;
      var progress = Math.max(0, Math.min(1, (vh - r.top) / vh));
      var scale = 1 - progress * 0.055;
      card.style.transform = 'scale(' + scale.toFixed(4) + ')';
      card.style.filter = 'brightness(' + (1 - progress * 0.28).toFixed(3) + ')';
    });
  }

  var ticking = false;
  function onScroll() {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(function () {
      updateAboutFill();
      updateCards();
      ticking = false;
    });
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', onScroll);
  onScroll();

  /* ---------- Service rows highlight in view (touch / scroll) ---------- */
  var serviceRows = document.querySelectorAll('.service-row');
  if ('IntersectionObserver' in window && serviceRows.length) {
    var sio = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        entry.target.classList.toggle('active', entry.isIntersecting);
      });
    }, { rootMargin: '-38% 0px -38% 0px' });
    serviceRows.forEach(function (row) { sio.observe(row); });
  }

  /* ---------- Animated counters ---------- */
  var counters = document.querySelectorAll('[data-count]');
  if ('IntersectionObserver' in window && counters.length) {
    var cio = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        cio.unobserve(entry.target);
        var target = parseInt(entry.target.getAttribute('data-count'), 10) || 0;
        var start = null;
        function step(ts) {
          if (!start) start = ts;
          var p = Math.min(1, (ts - start) / 1400);
          entry.target.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
          if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
      });
    }, { threshold: 0.5 });
    counters.forEach(function (c) { cio.observe(c); });
  }

  /* ---------- Delete confirmations (admin) ---------- */
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (!window.confirm(form.getAttribute('data-confirm'))) e.preventDefault();
    });
  });

  /* ---------- Image preview on admin upload fields ---------- */
  document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
    input.addEventListener('change', function () {
      var img = document.getElementById(input.getAttribute('data-preview'));
      if (img && input.files && input.files[0]) {
        img.src = URL.createObjectURL(input.files[0]);
        img.classList.remove('hidden');
      }
    });
  });
})();
