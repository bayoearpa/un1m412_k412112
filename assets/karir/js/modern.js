(function () {
  'use strict';

  // Navbar: transparan di atas hero, solid saat di-scroll
  var nav = document.getElementById('kmNav');
  function onScroll() {
    if (!nav) return;
    nav.classList.toggle('scrolled', window.scrollY > 24);
  }
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  // Menu mobile
  var burger = document.getElementById('kmBurger');
  var menu = document.getElementById('kmMenu');
  if (burger && menu) {
    burger.addEventListener('click', function () {
      var open = menu.classList.toggle('open');
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    menu.addEventListener('click', function (e) {
      if (e.target.tagName === 'A') {
        menu.classList.remove('open');
        burger.setAttribute('aria-expanded', 'false');
      }
    });
  }

  // Animasi muncul saat di-scroll
  var items = document.querySelectorAll('.rv');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) {
          en.target.classList.add('in');
          io.unobserve(en.target);
        }
      });
    }, { threshold: 0.12 });
    items.forEach(function (el) { io.observe(el); });
  } else {
    items.forEach(function (el) { el.classList.add('in'); });
  }

  // Lightbox galeri
  var lb = document.getElementById('kmLb');
  var lbImg = lb ? lb.querySelector('img') : null;
  function closeLb() { if (lb) { lb.classList.remove('open'); lbImg.removeAttribute('src'); } }
  document.querySelectorAll('.g,[data-lb]').forEach(function (g) {
    g.addEventListener('click', function () {
      if (!lb) return;
      lbImg.src = g.getAttribute('data-full');
      lbImg.alt = g.getAttribute('data-alt') || '';
      lb.classList.add('open');
    });
  });
  if (lb) {
    lb.addEventListener('click', function (e) {
      if (e.target === lb || e.target.tagName === 'BUTTON') closeLb();
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeLb(); });
  }
})();
