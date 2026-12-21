(function () {
  var REDUCE = window.matchMedia('(prefers-reduced-motion: reduce)');
  var DISPATCH_LINE = 'Tracked UK delivery in plain packaging.';
  var DISCLAIMER = 'For laboratory research use only. Not for human or veterinary use. Not a medicine, food or cosmetic. 18+.';

  var main = document.getElementById('main');
  if (!main || !window.Products) return;

  var fmt = new Intl.NumberFormat('en-GB', { style: 'currency', currency: 'GBP' });
  var CATEGORIES = { single: 'Single peptide', blend: 'Peptide blend', supplies: 'Lab supplies' };
  var TICK = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>';

  function esc(s) {
    return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
  }

  function paragraphs(text) {
    if (!text) return '';
    return String(text).split(/\n\s*\n/).map(function (t) { return t.trim(); }).filter(Boolean).map(function (t) {
      return '<p>' + esc(t) + '</p>';
    }).join('');
  }

  var id = new URLSearchParams(window.location.search).get('id');
  var p = id ? window.Products.getById(id) : null;

  if (!p) {
    main.innerHTML = '<section class="pp-missing"><div class="container"><h1>Product not found.</h1><a class="btn btn--primary" href="shop.html">Back to shop</a></div></section>';
    return;
  }

  document.title = p.name + ' | Peptide Store UK';

  var variants = (p.variants || []).filter(function (v) { return typeof v.price === 'number' && isFinite(v.price); });
  var images = (Array.isArray(p.images) ? p.images : [p.image]).filter(Boolean);
  var lab = p.lab || {};
  var hasLab = !!(lab.purity || lab.batch);

  /* Gallery */
  var thumbs = '';
  for (var i = 0; i < 3; i++) {
    thumbs += images[i]
      ? '<button type="button" class="pp-thumb" data-thumb="' + i + '" aria-label="Show image ' + (i + 1) + '" aria-pressed="' + (i === 0) + '"><img src="' + esc(images[i]) + '" alt="" loading="lazy"></button>'
      : '<div class="pp-thumb pp-thumb--empty" aria-hidden="true"></div>';
  }
  var gallery = '<div class="pp-gallery"><div class="pp-main">' +
    (images[0] ? '<img class="float" data-main-img src="' + esc(images[0]) + '" alt="' + esc(p.name) + '">' : '') +
    '</div><div class="pp-thumbs">' + thumbs + '</div></div>';

  /* Buy box */
  var buy = '';
  if (variants.length) {
    var sizes = variants.map(function (v, k) {
      return '<button type="button" class="pp-size" data-size="' + k + '" aria-pressed="' + (k === 0) + '">' + esc(v.size) + ' <span class="pp-size__price">' + esc(fmt.format(v.price)) + '</span></button>';
    }).join('');
    buy = '<p class="pp-price" data-price>' + esc(fmt.format(variants[0].price)) + '</p>' +
      '<div class="pp-field"><span class="pp-label" id="pp-size-label">Vial size</span><div class="pp-sizes" role="group" aria-labelledby="pp-size-label">' + sizes + '</div></div>' +
      '<div class="qty pp-qty"><button type="button" class="qty__btn" data-qty="-1" aria-label="Decrease quantity">−</button><span class="qty__value" data-qty-value aria-live="polite">1</span><button type="button" class="qty__btn" data-qty="1" aria-label="Increase quantity">+</button></div>' +
      '<label class="pp-check"><input type="checkbox" data-confirm><span id="pp-confirm-label">I confirm this is for research use only.</span></label>' +
      '<button type="button" class="btn btn--primary btn--block pp-add" data-add aria-describedby="pp-confirm-label" disabled>Add to basket</button>';
  }

  var labBox = '';
  if (hasLab) {
    var labDate = '';
    if (lab.date) {
      var ld = new Date(String(lab.date) + (/^\d{4}-\d{2}-\d{2}$/.test(String(lab.date)) ? 'T00:00:00Z' : ''));
      labDate = isNaN(ld.getTime()) ? String(lab.date) : ld.toLocaleDateString('en-GB', { day: 'numeric', month: 'long', year: 'numeric', timeZone: 'UTC' });
    }
    labBox = '<div class="pp-lab" id="lab"><div class="pp-lab__head"><h2 class="pp-lab__title">Lab report</h2>' +
      (lab.reportUrl ? '<a href="' + esc(lab.reportUrl) + '" download>Download</a>' : '<a href="#">Download</a>') + '</div><dl class="pp-lab__rows">' +
      (lab.purity ? '<div><dt>Purity</dt><dd>' + esc(lab.purity) + '</dd></div>' : '') +
      (lab.batch ? '<div><dt>Batch</dt><dd>' + esc(lab.batch) + '</dd></div>' : '') +
      (lab.method ? '<div><dt>Method</dt><dd>' + esc(lab.method) + '</dd></div>' : '') +
      (lab.testedBy ? '<div><dt>Tested by</dt><dd>' + esc(lab.testedBy) + '</dd></div>' : '') +
      (labDate ? '<div><dt>Test date</dt><dd>' + esc(labDate) + '</dd></div>' : '') +
      '</dl></div>';
  }

  var info = '<div class="pp-info"><h1 class="pp-name">' + esc(p.name) + '</h1>' + buy + labBox +
    (DISPATCH_LINE ? '<p class="pp-dispatch">' + esc(DISPATCH_LINE) + '</p>' : '') +
    '<p class="pp-disclaimer">' + esc(DISCLAIMER) + '</p></div>';

  /* Details */
  var specs = '';
  if (variants.length) specs += '<div><dt>Sizes</dt><dd>' + esc(variants.map(function (v) { return v.size; }).join(', ')) + '</dd></div>';
  if (p.category) specs += '<div><dt>Category</dt><dd>' + esc(CATEGORIES[p.category] || p.category) + '</dd></div>';
  if (lab.purity) specs += '<div><dt>Purity</dt><dd class="pp-mono">' + esc(lab.purity) + '</dd></div>';
  if (lab.batch) specs += '<div><dt>Batch</dt><dd class="pp-mono">' + esc(lab.batch) + '</dd></div>';

  if (p.cas) specs += '<div><dt>CAS number</dt><dd class="pp-mono">' + esc(p.cas) + '</dd></div>';
  if (p.formula) specs += '<div><dt>Molecular formula</dt><dd class="pp-mono">' + esc(p.formula) + '</dd></div>';
  if (p.mw) specs += '<div><dt>Molecular weight</dt><dd class="pp-mono">' + esc(p.mw) + '</dd></div>';
  if (p.form) specs += '<div><dt>Form</dt><dd>' + esc(p.form) + '</dd></div>';

  var tabs = [
    { key: 'specs', label: 'Specs', html: specs ? '<dl class="pp-specs">' + specs + '</dl>' : '' },
    { key: 'storage', label: 'Storage', html: paragraphs(p.storage) }
  ];
  var tabBtns = tabs.map(function (t, k) {
    return '<button type="button" role="tab" class="pp-tab" id="pp-tab-' + t.key + '" aria-controls="pp-panel-' + t.key + '" aria-selected="' + (k === 0) + '" tabindex="' + (k === 0 ? 0 : -1) + '">' + t.label + '</button>';
  }).join('');
  var tabPanels = tabs.map(function (t, k) {
    return '<div role="tabpanel" class="pp-panel" id="pp-panel-' + t.key + '" aria-labelledby="pp-tab-' + t.key + '"' + (k === 0 ? '' : ' hidden') + '>' + t.html + '</div>';
  }).join('');

  /* Related */
  var related = window.Products.getByCategory(p.category).filter(function (x) { return String(x.id) !== String(p.id); }).slice(0, 4);
  var cards = related.map(window.Products.renderProductCard);
  while (cards.length < 4) cards.push(window.Products.renderEmptySlot());

  main.innerHTML =
    '<section class="pp-top"><div class="container pp-grid">' + gallery + info + '</div></section>' +
    '<section class="pp-details"><div class="container"><h2 class="pp-h2">Details</h2><div class="pp-tabs"><div role="tablist" aria-label="Product details" class="pp-tablist">' + tabBtns + '</div>' + tabPanels + '</div></div></section>' +
    '<section class="pp-related"><div class="container"><h2 class="pp-h2">Often ordered with</h2><div class="pp-related__grid">' + cards.join('') + '</div></div></section>';

  /* Gallery behaviour */
  var mainImg = main.querySelector('[data-main-img]');
  var thumbBtns = main.querySelectorAll('[data-thumb]');
  thumbBtns.forEach(function (b) {
    b.addEventListener('click', function () {
      var n = Number(b.getAttribute('data-thumb'));
      if (mainImg) {
        mainImg.src = images[n];
        if (!REDUCE.matches && mainImg.animate && mainImg.decode) {
          mainImg.decode().then(function () {
            mainImg.animate([{ opacity: 0.4 }, { opacity: 1 }], { duration: 150, easing: 'cubic-bezier(.23,1,.32,1)' });
          }).catch(function () {});
        }
      }
      thumbBtns.forEach(function (o) { o.setAttribute('aria-pressed', String(o === b)); });
    });
  });

  /* Buy behaviour */
  if (variants.length) {
    var sel = 0;
    var qty = 1;
    var priceEl = main.querySelector('[data-price]');
    var sizeBtns = main.querySelectorAll('[data-size]');
    var qtyEl = main.querySelector('[data-qty-value]');
    var check = main.querySelector('[data-confirm]');
    var add = main.querySelector('[data-add]');
    var timer = null;

    sizeBtns.forEach(function (b) {
      b.addEventListener('click', function () {
        sel = Number(b.getAttribute('data-size'));
        sizeBtns.forEach(function (o) { o.setAttribute('aria-pressed', String(o === b)); });
        priceEl.textContent = fmt.format(variants[sel].price);
      });
    });
    main.querySelectorAll('.pp-qty [data-qty]').forEach(function (b) {
      b.addEventListener('click', function () {
        qty = Math.min(99, Math.max(1, qty + Number(b.getAttribute('data-qty'))));
        qtyEl.textContent = qty;
      });
    });
    check.addEventListener('change', function () { add.disabled = !check.checked; });
    add.addEventListener('click', function () {
      if (add.disabled || !window.Cart) return;
      window.Cart.add(p.id, variants[sel].size, qty);
      add.classList.add('is-added');
      add.innerHTML = TICK + '<span>Added to basket</span>';
      clearTimeout(timer);
      timer = setTimeout(function () {
        add.classList.remove('is-added');
        add.textContent = 'Add to basket';
      }, 2000);
    });
  }

  /* Tabs */
  var tabEls = Array.prototype.slice.call(main.querySelectorAll('[role="tab"]'));
  function activate(idx, focus) {
    tabEls.forEach(function (t, k) {
      var on = k === idx;
      t.setAttribute('aria-selected', String(on));
      t.tabIndex = on ? 0 : -1;
      var panel = document.getElementById(t.getAttribute('aria-controls'));
      panel.hidden = !on;
    });
    if (focus) tabEls[idx].focus();
  }
  tabEls.forEach(function (t, k) {
    t.addEventListener('click', function () { activate(k); });
    t.addEventListener('keydown', function (e) {
      var n = tabEls.length;
      var to = -1;
      if (e.key === 'ArrowRight') to = (k + 1) % n;
      else if (e.key === 'ArrowLeft') to = (k - 1 + n) % n;
      else if (e.key === 'Home') to = 0;
      else if (e.key === 'End') to = n - 1;
      if (to < 0) return;
      e.preventDefault();
      activate(to, true);
    });
  });
})();
