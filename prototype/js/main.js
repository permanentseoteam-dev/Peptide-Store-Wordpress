(function () {
  var DELIVERY_LINE = 'Tracked UK delivery in plain packaging.';
  var LOGO_SRC = '';      // e.g. 'assets/logo.svg'; text wordmark shown while empty
  var COMPANY = 'Peptide Store UK';

  function esc(s) {
    return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }

  function icon(inner) {
    return '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' + inner + '</svg>';
  }
  var ICONS = {
    search: icon('<circle cx="11" cy="11" r="6.5"/><path d="M16 16l4.5 4.5"/>'),
    user: icon('<circle cx="12" cy="8" r="4"/><path d="M4.5 20c.8-3.6 3.8-5.5 7.5-5.5s6.7 1.9 7.5 5.5"/>'),
    bag: icon('<path d="M5 8h14l-1 12H6L5 8z"/><path d="M9 8V7a3 3 0 0 1 6 0v1"/>'),
    menu: icon('<path d="M4 7h16M4 12h16M4 17h16"/>'),
    close: icon('<path d="M6 6l12 12M18 6L6 18"/>')
  };

  var file = location.pathname.split('/').pop();
  if (!file) file = 'index.html';
  var section = file === 'product.html' ? 'shop.html' : file === 'article.html' ? 'blog.html' : file;

  var NAV = [['Home', 'index.html'], ['Shop', 'shop.html'], ['Blog', 'blog.html']];
  var navHtml = NAV.map(function (n) {
    var cur = n[1] === section;
    return '<a href="' + n[1] + '"' + (cur ? ' class="is-current" aria-current="page"' : '') + '>' + n[0] + '</a>';
  }).join('');

  var logo = LOGO_SRC
    ? '<img src="' + esc(LOGO_SRC) + '" alt="' + esc(COMPANY) + '" height="32">'
    : '<span class="logo-text">' + esc(COMPANY) + '</span>';

  var top = '<a class="skip-link" href="#main">Skip to content</a>' +
    (DELIVERY_LINE ? '<div class="topbar"><div class="container">' + esc(DELIVERY_LINE) + '</div></div>' : '') +
    '<header class="site-header"><div class="site-header__inner">' +
    '<a class="logo" href="index.html">' + logo + '</a>' +
    '<nav id="main-nav" class="main-nav" aria-label="Main">' + navHtml + '</nav>' +
    '<div class="header-actions">' +
    '<button type="button" class="icon-btn" aria-label="Search">' + ICONS.search + '</button>' +
    '<button type="button" class="icon-btn" aria-label="Account">' + ICONS.user + '</button>' +
    '<button type="button" class="icon-btn header-basket" data-cart-open aria-label="Open basket">' + ICONS.bag +
    '<span class="cart-count" data-cart-count hidden>0</span></button>' +
    '<button class="icon-btn menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav" aria-label="Menu">' + ICONS.menu + '</button>' +
    '</div></div></header>';
  document.body.insertAdjacentHTML('afterbegin', top);

  var footer = '<footer class="site-footer"><div class="container">' +
    '<div class="site-footer__grid">' +
    '<div class="site-footer__brand"><a class="site-footer__wordmark" href="index.html">' + esc(COMPANY) + '</a>' +
    '<p>For laboratory research use only. Not for human or veterinary use. Not a medicine, food or cosmetic. 18+.</p></div>' +
    '<nav aria-label="Shop"><h2 class="site-footer__heading">Shop</h2><ul class="footer-links">' +
    '<li><a href="shop.html?cat=single">Peptides</a></li>' +
    '<li><a href="shop.html?cat=blend">Blends</a></li>' +
    '<li><a href="shop.html?cat=supplies">Lab supplies</a></li></ul></nav>' +
    '<nav aria-label="Explore"><h2 class="site-footer__heading">Explore</h2><ul class="footer-links">' +
    '<li><a href="index.html">Home</a></li>' +
    '<li><a href="shop.html">Shop all</a></li>' +
    '<li><a href="blog.html">Guides</a></li></ul></nav>' +
    '</div>' +
    '<div class="site-footer__bottom"><p>© ' + new Date().getFullYear() + ' ' + esc(COMPANY) + '</p></div>' +
    '</div></footer>';
  document.body.insertAdjacentHTML('beforeend', footer);

  var band = '<section class="newsletter-band" aria-labelledby="newsletter-title"><div class="container">' +
    '<h2 id="newsletter-title">Get 10% off your first order.</h2>' +
    '<form class="newsletter"><label class="visually-hidden" for="newsletter-email">Email address</label>' +
    '<input id="newsletter-email" type="email" name="email" placeholder="Email address" required autocomplete="email">' +
    '<button type="submit" class="newsletter__btn">Subscribe</button></form>' +
    '</div></section>';
  var mainEl = document.getElementById('main');
  if (mainEl) mainEl.insertAdjacentHTML('afterend', band);
  else document.querySelector('.site-footer').insertAdjacentHTML('beforebegin', band);

  // Mobile menu
  var header = document.querySelector('.site-header');
  var toggle = header.querySelector('.menu-toggle');
  function setMenu(open) {
    header.classList.toggle('is-menu-open', open);
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    toggle.innerHTML = open ? ICONS.close : ICONS.menu;
  }
  toggle.addEventListener('click', function () {
    setMenu(toggle.getAttribute('aria-expanded') !== 'true');
  });
  header.querySelector('.main-nav').addEventListener('click', function (e) {
    if (e.target.closest && e.target.closest('a')) setMenu(false);
  });
  document.addEventListener('pointerdown', function (e) {
    if (toggle.getAttribute('aria-expanded') === 'true' && !header.contains(e.target)) setMenu(false);
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
      setMenu(false);
      toggle.focus();
    }
  });

  // Accordion (details.accordion): animate close before removing [open]
  document.addEventListener('click', function (e) {
    var summary = e.target.closest && e.target.closest('details.accordion > summary');
    if (!summary) return;
    var d = summary.parentNode;
    if (!d.open) return;
    e.preventDefault();
    if (d.classList.contains('is-closing')) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { d.open = false; return; }
    var content = d.querySelector('.accordion__content');
    d.classList.add('is-closing');
    var done = false;
    function finish() {
      if (done) return;
      done = true;
      d.classList.remove('is-closing');
      d.open = false;
    }
    if (content) content.addEventListener('transitionend', finish, { once: true });
    var dur = getComputedStyle(document.documentElement).getPropertyValue('--dur').trim();
    var ms = parseFloat(dur) || 0;
    if (/[^m]s$/.test(dur)) ms *= 1000;
    if (ms <= 0) { finish(); return; }
    setTimeout(finish, ms + 60);
  });

  // Age gate
  (function () {
    var KEY = 'psuk-age-ok';
    try { if (localStorage.getItem(KEY) === '1') return; } catch (err) {}
    var html = document.documentElement;
    var parts = Array.prototype.slice.call(document.querySelectorAll('header, main, footer'));
    // Draft age-gate copy, pending owner review.
    var gate = document.createElement('div');
    gate.className = 'age-gate';
    gate.setAttribute('role', 'dialog');
    gate.setAttribute('aria-modal', 'true');
    gate.setAttribute('aria-labelledby', 'age-title');
    gate.innerHTML = '<div class="age-gate__card">' +
      '<h2 id="age-title">Are you 18 or over?</h2>' +
      '<p>This site sells laboratory research products to adults only.</p>' +
      '<div class="age-gate__actions">' +
      '<button type="button" class="btn btn--primary" data-age-yes>I am 18 or over</button>' +
      '<button type="button" class="btn age-gate__leave" data-age-leave>Leave</button>' +
      '</div></div>';
    document.body.appendChild(gate);
    html.classList.add('age-gate-open');
    parts.forEach(function (el) { el.setAttribute('inert', ''); });
    var yes = gate.querySelector('[data-age-yes]');
    var leave = gate.querySelector('[data-age-leave]');
    requestAnimationFrame(function () { gate.classList.add('is-open'); yes.focus(); });
    yes.addEventListener('click', function () {
      try { localStorage.setItem(KEY, '1'); } catch (err) {}
      gate.removeEventListener('keydown', trap);
      gate.remove();
      html.classList.remove('age-gate-open');
      parts.forEach(function (el) { el.removeAttribute('inert'); });
      document.body.setAttribute('tabindex', '-1');
      document.body.focus({ preventScroll: true });
      document.body.removeAttribute('tabindex');
    });
    leave.addEventListener('click', function () { location.href = 'https://www.google.co.uk'; });
    function trap(e) {
      if (e.key !== 'Tab') return;
      if (e.shiftKey && document.activeElement === yes) { e.preventDefault(); leave.focus(); }
      else if (!e.shiftKey && document.activeElement === leave) { e.preventDefault(); yes.focus(); }
    }
    gate.addEventListener('keydown', trap);
  })();

  // Newsletter
  var form = document.querySelector('.newsletter');
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (form.checkValidity()) {
      var done = document.createElement('p');
      done.className = 'newsletter__done';
      done.setAttribute('role', 'status');
      done.tabIndex = -1;
      done.textContent = 'Thanks, check your inbox.';
      form.replaceWith(done);
      done.focus();
    }
  });
})();
