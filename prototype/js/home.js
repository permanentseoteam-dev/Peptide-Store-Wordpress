(function () {
  var P = window.Products;
  if (!P) return;

  function esc(s) {
    return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }

  var top = P.getBestSellers(1)[0] || null;
  var lab = (top && top.lab) || {};

  // Hero
  var panel = document.querySelector('[data-hero-panel]');
  if (panel && top) {
    var html = '';
    if (top.image) html += '<img class="home-hero__img float" src="' + esc(top.image) + '" alt="' + esc(top.name) + '">';
    panel.innerHTML = html;
  }

  // Best sellers
  var grid = document.querySelector('[data-best-sellers]');
  if (grid) {
    var items = P.getBestSellers(4).map(P.renderProductCard);
    while (items.length < 4) items.push(P.renderEmptySlot());
    grid.innerHTML = items.join('');
  }

  // Lab report card
  var vals = { name: top && top.name, purity: lab.purity, batch: lab.batch };
  Object.keys(vals).forEach(function (k) {
    var el = document.querySelector('[data-report="' + k + '"]');
    if (el) el.textContent = vals[k] || '';
  });
  var report = document.querySelector('.report-card');
  if (report && (!top || (!lab.purity && !lab.batch))) report.hidden = true;

  // Batch lookup
  var form = document.querySelector('[data-batch-form]');
  if (form) {
    var input = form.querySelector('input');
    var msg = form.querySelector('[data-batch-msg]');
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var q = input.value.trim().toUpperCase();
      if (!q) { input.focus(); return; }
      var hit = P.getAll().filter(function (p) {
        return p.lab && p.lab.batch != null && String(p.lab.batch).toUpperCase() === q;
      })[0];
      if (hit) {
        msg.textContent = '';
        location.href = 'product.html?id=' + encodeURIComponent(hit.id) + '#lab';
      } else {
        msg.textContent = 'No report found for that batch.';
      }
    });
  }

  // Scroll reveal
  var REDUCE = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (REDUCE.matches || !('IntersectionObserver' in window)) return;
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (en) {
      if (!en.isIntersecting) return;
      en.target.classList.add('is-in');
      io.unobserve(en.target);
    });
  }, { rootMargin: '0px 0px -10% 0px', threshold: 0.15 });
  function reveal(el, delay) {
    if (delay != null) el.style.setProperty('--delay', delay + 'ms');
    el.classList.add('reveal');
    if (el.getBoundingClientRect().top < window.innerHeight) { el.classList.add('is-in'); return; }
    io.observe(el);
  }
  document.querySelectorAll('.home-head').forEach(function (el) { reveal(el); });
  if (grid) {
    var d1 = [0, 50, 90, 120];
    Array.prototype.forEach.call(grid.children, function (el, i) { reveal(el, d1[i] != null ? d1[i] : 120); });
  }
  var d2 = [0, 60, 100];
  document.querySelectorAll('.cat-card').forEach(function (el, i) { reveal(el, d2[i] != null ? d2[i] : 100); });
  if (report && !report.hidden) reveal(report);
  var gl = document.querySelector('.guide-list');
  if (gl) reveal(gl);
  var al = document.querySelector('.accordion-list');
  if (al) reveal(al);
})();
