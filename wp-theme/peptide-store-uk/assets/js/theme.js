(function () {
  'use strict';
  var doc = document;
  var html = doc.documentElement;
  var REDUCE = window.matchMedia('(prefers-reduced-motion: reduce)');

  // Mobile menu
  var ICON = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">';
  var ICON_MENU = ICON + '<path d="M4 7h16M4 12h16M4 17h16"/></svg>';
  var ICON_CLOSE = ICON + '<path d="M6 6l12 12M18 6L6 18"/></svg>';
  var header = doc.querySelector('.site-header');
  var toggle = header && header.querySelector('.menu-toggle');
  if (header && toggle) {
    var setMenu = function (open) {
      header.classList.toggle('is-menu-open', open);
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      toggle.innerHTML = open ? ICON_CLOSE : ICON_MENU;
    };
    toggle.addEventListener('click', function () {
      setMenu(toggle.getAttribute('aria-expanded') !== 'true');
    });
    var nav = header.querySelector('.main-nav');
    if (nav) nav.addEventListener('click', function (e) {
      if (e.target.closest && e.target.closest('a')) setMenu(false);
    });
    doc.addEventListener('pointerdown', function (e) {
      if (toggle.getAttribute('aria-expanded') === 'true' && !header.contains(e.target)) setMenu(false);
    });
    doc.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
        setMenu(false);
        toggle.focus();
      }
    });
  }

  // Accordion: animate close before removing [open]
  doc.addEventListener('click', function (e) {
    var summary = e.target.closest && e.target.closest('details.accordion > summary');
    if (!summary) return;
    var d = summary.parentNode;
    if (!d.open) return;
    e.preventDefault();
    if (d.classList.contains('is-closing')) return;
    if (REDUCE.matches) { d.open = false; return; }
    var content = d.querySelector('.accordion__content');
    d.classList.add('is-closing');
    var done = false;
    var finish = function () {
      if (done) return;
      done = true;
      d.classList.remove('is-closing');
      d.open = false;
    };
    if (content) content.addEventListener('transitionend', finish, { once: true });
    var dur = getComputedStyle(html).getPropertyValue('--dur').trim();
    var ms = parseFloat(dur) || 0;
    if (/[^m]s$/.test(dur)) ms *= 1000;
    if (ms <= 0) { finish(); return; }
    setTimeout(finish, ms + 60);
  });

  // Scroll reveal: [data-reveal] (+ --delay inline)
  var io = null;
  function revealOff() {
    return REDUCE.matches || !('IntersectionObserver' in window) ||
      (doc.body && doc.body.classList.contains('elementor-editor-active'));
  }
  window.psukReveal = function (root) {
    if (revealOff()) return;
    if (!io) {
      io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (!en.isIntersecting) return;
          en.target.classList.add('is-in');
          io.unobserve(en.target);
        });
      }, { rootMargin: '0px 0px -10% 0px', threshold: 0.15 });
    }
    (root || doc).querySelectorAll('[data-reveal]').forEach(function (el) {
      if (el.classList.contains('reveal')) return;
      el.classList.add('reveal');
      if (el.getBoundingClientRect().top < window.innerHeight) el.classList.add('is-in');
      else io.observe(el);
    });
  };
  window.psukReveal();

  // Age gate
  var gate = doc.querySelector('[data-psuk-age-gate]');
  if (gate) {
    var KEY = 'psuk-age-ok';
    var preview = gate.hasAttribute('data-preview');
    var ok = false;
    try { ok = localStorage.getItem(KEY) === '1'; } catch (err) {}
    if (ok && !preview) {
      gate.remove();
    } else {
      var yes = gate.querySelector('[data-age-yes]');
      var leave = gate.querySelector('[data-age-leave]');
      var others = Array.prototype.filter.call(doc.body.children, function (el) {
        return el !== gate && !/^(SCRIPT|STYLE|LINK|NOSCRIPT)$/.test(el.tagName);
      });
      var trap = function (e) {
        if (e.key !== 'Tab' || !yes || !leave) return;
        if (e.shiftKey && doc.activeElement === yes) { e.preventDefault(); leave.focus(); }
        else if (!e.shiftKey && doc.activeElement === leave) { e.preventDefault(); yes.focus(); }
      };
      gate.hidden = false;
      html.classList.add('age-gate-open');
      others.forEach(function (el) { el.setAttribute('inert', ''); });
      requestAnimationFrame(function () {
        gate.classList.add('is-open');
        if (yes) yes.focus();
      });
      gate.addEventListener('keydown', trap);
      if (yes) yes.addEventListener('click', function () {
        try { localStorage.setItem(KEY, '1'); } catch (err) {}
        gate.removeEventListener('keydown', trap);
        gate.remove();
        html.classList.remove('age-gate-open');
        others.forEach(function (el) { el.removeAttribute('inert'); });
        doc.body.setAttribute('tabindex', '-1');
        doc.body.focus({ preventScroll: true });
        doc.body.removeAttribute('tabindex');
        doc.dispatchEvent(new CustomEvent('psuk:age-confirmed'));
      });
      if (leave) leave.addEventListener('click', function () {
        location.href = gate.getAttribute('data-leave-url') || 'https://www.google.co.uk';
      });
    }
  }
})();
