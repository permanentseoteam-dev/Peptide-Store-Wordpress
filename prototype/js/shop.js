(function () {
  var REDUCE = window.matchMedia('(prefers-reduced-motion: reduce)');
  var PAGE = 9;
  var CATS = ['all', 'single', 'blend', 'supplies'];
  var BANDS = [
    { id: 'u30', label: 'Under £30', test: function (p) { return p < 30; } },
    { id: 'm', label: '£30-£60', test: function (p) { return p >= 30 && p <= 60; } },
    { id: 'o60', label: 'Over £60', test: function (p) { return p > 60; } }
  ];

  var all = window.Products.getAll();
  var grid = document.getElementById('shop-grid');
  var emptyBox = document.getElementById('shop-empty');
  var moreBox = document.getElementById('shop-more');
  var moreBtn = document.getElementById('show-more');
  var sortEl = document.getElementById('sort');
  var groups = document.getElementById('filter-groups');
  var catBtns = Array.prototype.slice.call(document.querySelectorAll('.shop__cat'));

  var state = { cat: 'all', sizes: [], bands: [], stock: false, sort: 'best', shown: PAGE };

  function minPrice(p) {
    var v = (p.variants || []).map(function (x) { return x.price; })
      .filter(function (n) { return typeof n === 'number' && isFinite(n); });
    return v.length ? Math.min.apply(null, v) : null;
  }

  var hasStock = all.some(function (p) { return typeof p.inStock === 'boolean'; });

  function sizeList() {
    var seen = {};
    all.forEach(function (p) {
      (p.variants || []).forEach(function (v) {
        if (v.size != null && v.size !== '') seen[String(v.size)] = true;
      });
    });
    return Object.keys(seen).sort(function (a, b) {
      var x = parseFloat(a), y = parseFloat(b);
      var xn = isNaN(x), yn = isNaN(y);
      if (xn !== yn) return xn ? 1 : -1;
      if (!xn && x !== y) return x - y;
      return a < b ? -1 : a > b ? 1 : 0;
    });
  }

  function esc(s) {
    return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }

  function group(title, inner) {
    return '<details class="accordion"' + (window.matchMedia('(min-width: 768px)').matches ? ' open' : '') + '><summary class="accordion__summary"><span>' + title +
      '</span><span class="accordion__icon" aria-hidden="true"></span></summary><div class="accordion__content">' +
      inner + '</div></details>';
  }

  function check(name, value, label, id) {
    return '<label class="check" for="' + id + '"><input type="checkbox" id="' + id + '" name="' + name +
      '" value="' + esc(value) + '"><span class="check__box" aria-hidden="true"></span><span>' + esc(label) + '</span></label>';
  }

  function buildFilters() {
    var html = '';
    var sizes = sizeList();
    if (sizes.length) {
      html += group('Vial size', sizes.map(function (s, i) { return check('size', s, s, 'f-size-' + i); }).join(''));
    }
    html += group('Price', BANDS.map(function (b) { return check('band', b.id, b.label, 'f-band-' + b.id); }).join(''));
    if (hasStock) html += group('In stock', check('stock', '1', 'In stock only', 'f-stock'));
    groups.innerHTML = html;
  }

  function readUrl() {
    var c = new URLSearchParams(location.search).get('cat');
    state.cat = CATS.indexOf(c) > -1 ? c : 'all';
  }

  function writeUrl() {
    var u = new URL(location.href);
    if (state.cat === 'all') u.searchParams.delete('cat'); else u.searchParams.set('cat', state.cat);
    history.replaceState(null, '', u.pathname + u.search + u.hash);
  }

  function syncCats() {
    catBtns.forEach(function (b) {
      var on = b.getAttribute('data-cat') === state.cat;
      b.setAttribute('aria-pressed', on ? 'true' : 'false');
    });
  }

  function filtered() {
    var list = all.filter(function (p) {
      if (state.cat !== 'all' && p.category !== state.cat) return false;
      if (state.sizes.length) {
        var ok = (p.variants || []).some(function (v) { return state.sizes.indexOf(String(v.size)) > -1; });
        if (!ok) return false;
      }
      if (state.bands.length) {
        var m = minPrice(p);
        if (m === null) return false;
        var hit = BANDS.some(function (b) { return state.bands.indexOf(b.id) > -1 && b.test(m); });
        if (!hit) return false;
      }
      if (state.stock && p.inStock !== true) return false;
      return true;
    });
    var idx = list.map(function (p, i) { return { p: p, i: i }; });
    idx.sort(function (a, b) {
      var r = 0;
      if (state.sort === 'best') r = (b.p.bestSeller === true) - (a.p.bestSeller === true);
      else if (state.sort === 'new') r = (b.p.isNew === true) - (a.p.isNew === true);
      else {
        var x = minPrice(a.p), y = minPrice(b.p);
        if (x === null && y === null) r = 0;
        else if (x === null) r = 1;
        else if (y === null) r = -1;
        else r = state.sort === 'price-asc' ? x - y : y - x;
      }
      return r || a.i - b.i;
    });
    return idx.map(function (o) { return o.p; });
  }

  function render(focusFrom) {
    if (!all.length) {
      var slots = '';
      for (var i = 0; i < PAGE; i++) slots += window.Products.renderEmptySlot();
      grid.innerHTML = slots;
      grid.hidden = false;
      emptyBox.hidden = true;
      moreBox.hidden = true;
      return;
    }
    var list = filtered();
    if (!list.length) {
      grid.innerHTML = '';
      grid.hidden = true;
      emptyBox.hidden = false;
      moreBox.hidden = true;
      return;
    }
    grid.hidden = false;
    emptyBox.hidden = true;
    grid.innerHTML = list.slice(0, state.shown).map(window.Products.renderProductCard).join('');
    moreBox.hidden = state.shown >= list.length;
    if (typeof focusFrom === 'number') {
      if (!REDUCE.matches) {
        var delays = [0, 40, 70];
        for (var j = 0; j < 3 && grid.children[focusFrom + j]; j++) {
          var c = grid.children[focusFrom + j];
          c.style.setProperty('--delay', delays[j] + 'ms');
          c.classList.add('reveal', 'is-in');
        }
      }
      var card = grid.children[focusFrom];
      var link = card && card.querySelector('.product-card__title a');
      if (link) link.focus();
    }
  }

  function update() {
    state.shown = PAGE;
    render();
  }

  function collect() {
    state.sizes = Array.prototype.map.call(groups.querySelectorAll('input[name="size"]:checked'), function (e) { return e.value; });
    state.bands = Array.prototype.map.call(groups.querySelectorAll('input[name="band"]:checked'), function (e) { return e.value; });
    var st = groups.querySelector('input[name="stock"]');
    state.stock = !!(st && st.checked);
  }

  catBtns.forEach(function (b) {
    b.addEventListener('click', function () {
      state.cat = b.getAttribute('data-cat');
      syncCats();
      writeUrl();
      update();
    });
  });

  groups.addEventListener('change', function () { collect(); update(); });
  sortEl.addEventListener('change', function () { state.sort = sortEl.value; update(); });

  moreBtn.addEventListener('click', function () {
    var prev = state.shown;
    state.shown += PAGE;
    render(prev);
  });

  document.getElementById('clear-filters').addEventListener('click', function () {
    state.cat = 'all';
    state.sort = 'best';
    sortEl.value = 'best';
    Array.prototype.forEach.call(groups.querySelectorAll('input[type="checkbox"]'), function (e) { e.checked = false; });
    collect();
    syncCats();
    writeUrl();
    update();
  });

  buildFilters();
  readUrl();
  syncCats();
  render();
})();
