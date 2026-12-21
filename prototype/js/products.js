(function () {
  var fmt = new Intl.NumberFormat('en-GB', { style: 'currency', currency: 'GBP' });

  var PLUS_SVG = '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="10" y1="4" x2="10" y2="16"/><line x1="4" y1="10" x2="16" y2="10"/></svg>';

  function escapeHtml(str) {
    return String(str == null ? '' : str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function formatPrice(n) {
    return fmt.format(n);
  }

  function getAll() {
    return window.PRODUCTS || [];
  }

  function getById(id) {
    return getAll().find(function (p) { return String(p.id) === String(id); }) || null;
  }

  function getBestSellers(limit) {
    var list = getAll().filter(function (p) { return p.bestSeller === true; });
    return limit ? list.slice(0, limit) : list;
  }

  function getByCategory(cat) {
    return getAll().filter(function (p) { return p.category === cat; });
  }

  function renderProductCard(p) {
    var id = escapeHtml(p.id);
    var name = escapeHtml(p.name);
    var v = null;
    var vmin = Infinity;
    (p.variants || []).forEach(function (x) {
      if (typeof x.price !== 'number' || !isFinite(x.price)) return;
      var n = parseFloat(x.size);
      if (!v) { v = x; if (!isNaN(n)) vmin = n; }
      else if (!isNaN(n) && n < vmin) { v = x; vmin = n; }
    });
    var tag = p.bestSeller === true ? 'Best seller' : (p.isNew === true ? 'New' : '');
    var html = '<article class="product-card">' +
      '<div class="product-card__media">' +
      (p.image ? '<img src="' + escapeHtml(p.image) + '" alt="" loading="lazy" width="600" height="600">' : '') +
      (tag ? '<span class="product-card__tag">' + tag + '</span>' : '') +
      '</div><div class="product-card__body">' +
      '<h3 class="product-card__title"><a class="product-card__link" href="product.html?id=' + id + '">' + name + '</a></h3>';
    if (v) {
      var size = escapeHtml(v.size);
      html += '<p class="product-card__meta"><span class="product-card__size">' + size + '</span>' +
        '<span class="product-card__price">' + escapeHtml(formatPrice(v.price)) + '</span></p>' +
        '<button type="button" class="product-card__add" data-add-to-cart data-id="' + id +
        '" data-size="' + size + '" aria-label="Add ' + name + ' ' + size + ' to basket">' + PLUS_SVG + '</button>';
    }
    return html + '</div></article>';
  }

  function renderEmptySlot() {
    return '<div class="product-card product-card--empty" aria-hidden="true"></div>';
  }

  window.Products = {
    getAll: getAll,
    getById: getById,
    getBestSellers: getBestSellers,
    getByCategory: getByCategory,
    renderProductCard: renderProductCard,
    renderEmptySlot: renderEmptySlot
  };
})();
