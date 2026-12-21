(function () {
  var KEY = 'psuk-cart';
  var root = document.documentElement;
  var fmt = new Intl.NumberFormat('en-GB', { style: 'currency', currency: 'GBP' });
  var opener = null;
  var CLOSE_SVG = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><line x1="6" y1="6" x2="18" y2="18"/><line x1="18" y1="6" x2="6" y2="18"/></svg>';

  function escapeHtml(s) {
    return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
  }

  function read() {
    try {
      var a = JSON.parse(localStorage.getItem(KEY));
      return Array.isArray(a) ? a : [];
    } catch (e) { return []; }
  }

  function write(c) {
    try { localStorage.setItem(KEY, JSON.stringify(c)); } catch (e) {}
  }

  function lookup(l) {
    var p = window.Products && window.Products.getById(l.id);
    if (!p) return null;
    var v = (p.variants || []).find(function (x) { return String(x.size) === String(l.size); });
    return v && typeof v.price === 'number' && isFinite(v.price) ? { name: p.name, price: v.price } : null;
  }

  function load() {
    var raw = read();
    var out = [];
    raw.forEach(function (l) {
      var q = Math.floor(Number(l && l.qty));
      if (l && q > 0 && lookup(l)) out.push({ id: String(l.id), size: String(l.size), qty: q });
    });
    if (out.length !== raw.length) write(out);
    return out;
  }

  var host = document.createElement('div');
  host.innerHTML =
    '<div class="cart-overlay" data-cart-close></div>' +
    '<aside class="cart-panel" role="dialog" aria-modal="true" aria-labelledby="cart-title">' +
    '<div class="cart-panel__head"><h2 id="cart-title" class="cart-panel__title">Basket</h2><button type="button" class="icon-btn" data-cart-close aria-label="Close basket">' + CLOSE_SVG + '</button></div>' +
    '<div class="cart-panel__body" data-cart-body></div>' +
    '<div class="cart-panel__foot" data-cart-foot hidden><div class="cart-subtotal"><span>Subtotal</span><span data-cart-subtotal></span></div><label class="cart-check"><input type="checkbox" data-cart-ruo><span>I confirm I am 18+, these products are for laboratory research use only, and I agree to the Terms.</span></label><button type="button" class="btn btn--primary btn--block" data-cart-checkout disabled>Checkout</button></div>' +
    '</aside>';
  while (host.firstChild) document.body.appendChild(host.firstChild);

  var panel = document.querySelector('.cart-panel');
  var bodyEl = panel.querySelector('[data-cart-body]');
  var footEl = panel.querySelector('[data-cart-foot]');
  var subEl = panel.querySelector('[data-cart-subtotal]');
  var closeBtn = panel.querySelector('.icon-btn');
  var ruoEl = panel.querySelector('[data-cart-ruo]');
  var checkoutBtn = panel.querySelector('[data-cart-checkout]');
  var lastQty = null;
  var lastSig = null;

  function render(bump) {
    var cart = load();
    var total = 0;
    var qtyTotal = 0;
    var html = '';
    var rows = [];
    cart.forEach(function (l, i) {
      var info = lookup(l);
      var name = escapeHtml(info.name);
      var size = escapeHtml(l.size);
      var price = escapeHtml(fmt.format(info.price * l.qty));
      total += info.price * l.qty;
      qtyTotal += l.qty;
      rows.push({ qty: l.qty, price: price });
      html += '<li class="cart-item" data-key="' + i + '"><div class="cart-item__info"><p class="cart-item__name"><a href="product.html?id=' + encodeURIComponent(l.id) + '">' + name + '</a></p><p class="cart-item__size">' + size + '</p>' +
        '<button type="button" class="cart-item__remove" data-remove aria-label="Remove ' + name + ' ' + size + '">Remove</button></div>' +
        '<div class="qty"><button type="button" class="qty__btn" data-qty="-1" aria-label="Decrease quantity of ' + name + '">−</button><span class="qty__value" aria-live="polite">' + l.qty + '</span><button type="button" class="qty__btn" data-qty="1" aria-label="Increase quantity of ' + name + '">+</button></div>' +
        '<p class="cart-item__price">' + price + '</p></li>';
    });
    var sig = cart.map(function (l) { return l.id + '|' + l.size; }).join(',');
    var items = bodyEl.querySelectorAll('.cart-item');
    if (cart.length && sig === lastSig && items.length === cart.length) {
      rows.forEach(function (r, i) {
        items[i].querySelector('.qty__value').textContent = r.qty;
        items[i].querySelector('.cart-item__price').textContent = r.price;
      });
    } else {
      bodyEl.innerHTML = cart.length
        ? '<ul class="cart-list">' + html + '</ul>'
        : '<div class="cart-empty"><p>Your basket is empty.</p><a class="btn btn--primary" href="shop.html">Shop peptides</a></div>';
    }
    lastSig = sig;
    footEl.hidden = !cart.length;
    subEl.textContent = fmt.format(total);
    var grew = bump && lastQty !== null && qtyTotal > lastQty;
    var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    document.querySelectorAll('[data-cart-count]').forEach(function (el) {
      el.textContent = qtyTotal;
      el.hidden = qtyTotal === 0;
      if (grew && !still && el.animate) {
        el.getAnimations().forEach(function (a) { a.cancel(); });
        el.animate([{ transform: 'scale(1)' }, { transform: 'scale(1.3)', offset: 0.35 }, { transform: 'scale(1)' }], { duration: 280, easing: 'cubic-bezier(.23,1,.32,1)' });
      }
    });
    lastQty = qtyTotal;
  }

  function resetConsent() {
    ruoEl.checked = false;
    checkoutBtn.disabled = true;
  }

  function add(id, size, qty) {
    var n = Math.floor(Number(qty === undefined ? 1 : qty));
    if (!(n > 0)) return;
    var cart = load();
    var line = cart.find(function (l) { return l.id === String(id) && l.size === String(size); });
    if (line) line.qty += n;
    else if (lookup({ id: id, size: size })) cart.push({ id: String(id), size: String(size), qty: n });
    else return;
    write(cart);
    render(true);
  }

  // Tick dwell, matches --dur-tick token.
  var TICK_MS = 1500;
  var TICK_SVG = '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="4,10.5 8.5,15 16,5.5"/></svg>';
  var ticks = new WeakMap();

  function confirmAdd(btn) {
    var t = ticks.get(btn);
    if (t) clearTimeout(t.timer);
    else t = { html: btn.innerHTML, label: btn.getAttribute('aria-label') };
    btn.innerHTML = TICK_SVG;
    btn.setAttribute('aria-label', 'Added');
    btn.classList.add('is-added');
    t.timer = setTimeout(function () {
      btn.classList.remove('is-added');
      btn.innerHTML = t.html;
      if (t.label == null) btn.removeAttribute('aria-label');
      else btn.setAttribute('aria-label', t.label);
      ticks.delete(btn);
    }, TICK_MS);
    ticks.set(btn, t);
  }

  function clear() {
    write([]);
    render();
  }

  function open(from) {
    if (root.classList.contains('age-gate-open')) return;
    if (!root.classList.contains('cart-is-open')) opener = from || document.activeElement;
    resetConsent();
    root.classList.add('cart-is-open');
    closeBtn.focus();
  }

  function close() {
    if (!root.classList.contains('cart-is-open')) return;
    root.classList.remove('cart-is-open');
    if (opener && opener.focus) opener.focus();
    opener = null;
  }

  document.addEventListener('click', function (e) {
    var t = e.target;
    if (!t.closest) return;
    var el;
    if ((el = t.closest('[data-cart-open]'))) { open(el); return; }
    if (t.closest('[data-cart-close]')) { close(); return; }
    if ((el = t.closest('[data-add-to-cart]'))) { add(el.getAttribute('data-id'), el.getAttribute('data-size'), 1); confirmAdd(el); return; }
    if ((el = t.closest('[data-cart-checkout]'))) {
      if (el.disabled || !ruoEl.checked) return;
      clear();
      location.href = 'thank-you.html';
      return;
    }
    if (((el = t.closest('[data-qty]')) || (el = t.closest('[data-remove]'))) && panel.contains(el)) {
      var item = el.closest('.cart-item');
      var key = item.getAttribute('data-key');
      var which = el.hasAttribute('data-remove') ? '[data-remove]' : '[data-qty="' + el.getAttribute('data-qty') + '"]';
      var cart = load();
      var line = cart[Number(key)];
      if (!line) return;
      if (el.hasAttribute('data-remove')) cart.splice(cart.indexOf(line), 1);
      else {
        line.qty += Number(el.getAttribute('data-qty'));
        if (line.qty < 1) cart.splice(cart.indexOf(line), 1);
      }
      write(cart);
      render();
      var next = bodyEl.querySelector('.cart-item[data-key="' + key + '"] ' + which) ||
        bodyEl.querySelector('.cart-item[data-key="' + key + '"] [data-qty]') || closeBtn;
      next.focus();
    }
  });

  ruoEl.addEventListener('change', function () { checkoutBtn.disabled = !ruoEl.checked; });

  document.addEventListener('keydown', function (e) {
    if (!root.classList.contains('cart-is-open')) return;
    if (e.key === 'Escape') { close(); return; }
    if (e.key !== 'Tab') return;
    var f = panel.querySelectorAll('a[href], button:not([disabled]), input:not([disabled])');
    f = Array.prototype.filter.call(f, function (x) { return !x.closest('[hidden]'); });
    if (!f.length) return;
    var first = f[0];
    var last = f[f.length - 1];
    if (!panel.contains(document.activeElement)) { e.preventDefault(); first.focus(); }
    else if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
    else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
  });

  window.addEventListener('storage', function (e) {
    if (e.key === KEY || e.key === null) render();
  });

  window.Cart = { add: add, clear: clear, open: open, close: close };
  render();
})();
