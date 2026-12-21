(function ($) {
  'use strict';

  var root = document.documentElement;
  var opener = null;
  var TICK_MS = 1500;
  var TICK_SVG = '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="4,10.5 8.5,15 16,5.5"/></svg>';
  var ticks = new WeakMap();

  function panel() { return document.querySelector('.cart-panel'); }
  function reduced() { return window.matchMedia('(prefers-reduced-motion: reduce)').matches; }

  function open(from) {
    var p = panel();
    if (!p || root.classList.contains('age-gate-open')) return;
    if (!root.classList.contains('cart-is-open')) opener = from || document.activeElement;
    root.classList.add('cart-is-open');
    var close = p.querySelector('.icon-btn');
    if (close) close.focus();
    document.dispatchEvent(new CustomEvent('psuk:cart-opened'));
  }

  function close() {
    if (!root.classList.contains('cart-is-open')) return;
    root.classList.remove('cart-is-open');
    if (opener && opener.focus) opener.focus();
    opener = null;
    document.dispatchEvent(new CustomEvent('psuk:cart-closed'));
  }

  function applyFragments(data) {
    if (!data || !data.fragments) return;
    $.each(data.fragments, function (sel, html) { $(sel).replaceWith(html); });
    try {
      if (data.cart_hash && window.sessionStorage) sessionStorage.setItem('wc_cart_hash', data.cart_hash);
    } catch (e) {}
  }

  function bump() {
    if (reduced()) return;
    document.querySelectorAll('[data-cart-count]').forEach(function (el) {
      if (!el.animate) return;
      el.getAnimations().forEach(function (a) { a.cancel(); });
      el.animate([{ transform: 'scale(1)' }, { transform: 'scale(1.3)', offset: 0.35 }, { transform: 'scale(1)' }], { duration: 280, easing: 'cubic-bezier(.23,1,.32,1)' });
    });
  }

  function tick(btn) {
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

  $(document.body).on('added_to_cart', function (e, fragments, hash, $btn) {
    bump();
    if ($btn && $btn.length && $btn[0].hasAttribute('data-add-to-cart')) tick($btn[0]);
  });

  document.addEventListener('click', function (e) {
    var t = e.target;
    if (!t.closest) return;
    var el = t.closest('[data-cart-open]');
    if (el) { e.preventDefault(); open(el); return; }
    if (t.closest('[data-cart-close]')) { close(); return; }

    var p = panel();
    var ctl = t.closest('[data-qty], [data-remove]');
    if (!ctl || !p || !p.contains(ctl) || !window.psukCart) return;
    var item = ctl.closest('.cart-item');
    if (!item) return;
    var key = item.getAttribute('data-key');
    var cur = parseInt(item.querySelector('.qty__value').textContent, 10) || 1;
    var qty = ctl.hasAttribute('data-remove') ? 0 : Math.max(0, cur + Number(ctl.getAttribute('data-qty')));
    var which = ctl.hasAttribute('data-remove') ? '[data-remove]' : '[data-qty="' + ctl.getAttribute('data-qty') + '"]';
    p.setAttribute('aria-busy', 'true');
    $.post(psukCart.endpoint, { key: key, qty: qty, nonce: psukCart.nonce })
      .done(function (data) {
        applyFragments(data);
        $(document.body).trigger('wc_fragments_refreshed');
        var np = panel();
        var next = np && (np.querySelector('.cart-item[data-key="' + key + '"] ' + which) || np.querySelector('.cart-item[data-key="' + key + '"] [data-qty]') || np.querySelector('.icon-btn'));
        if (next) next.focus();
      })
      .always(function () {
        var np = panel();
        if (np) np.removeAttribute('aria-busy');
      });
  });

  document.addEventListener('keydown', function (e) {
    if (!root.classList.contains('cart-is-open')) return;
    var p = panel();
    if (!p) return;
    if (e.key === 'Escape') { close(); return; }
    if (e.key !== 'Tab') return;
    var f = Array.prototype.filter.call(p.querySelectorAll('a[href], button:not([disabled]), input:not([disabled])'), function (x) { return !x.closest('[hidden]'); });
    if (!f.length) return;
    var first = f[0];
    var last = f[f.length - 1];
    if (!p.contains(document.activeElement)) { e.preventDefault(); first.focus(); }
    else if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
    else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
  });
})(jQuery);
