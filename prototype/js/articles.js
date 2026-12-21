(function () {
  var ARROW = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7 17L17 7M8 7h9v9"/></svg>';

  var CHART = '<svg class="art-card__chart" viewBox="0 0 300 70" preserveAspectRatio="none" fill="none" stroke="var(--cobalt)" stroke-width="1.5" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M0 62 H52 Q57 62 60 56 Q63 62 68 62 H112 L120 59 L125 62 H150 L156 6 L162 62 H188 Q193 62 196 53 Q199 62 204 62 H300" vector-effect="non-scaling-stroke"/></svg>';

  function esc(s) {
    return String(s == null ? '' : s)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function all() { return Array.isArray(window.ARTICLES) ? window.ARTICLES : []; }

  function row(a) {
    return '<a class="guide-row" href="article.html?id=' + encodeURIComponent(a.id) + '"><span>' + esc(a.title) + '</span>' + ARROW + '</a>';
  }

  function formatDate(d) {
    if (!d) return '';
    var dt = new Date(String(d) + 'T00:00:00Z');
    if (isNaN(dt.getTime())) return '';
    return dt.toLocaleDateString('en-GB', { day: 'numeric', month: 'long', year: 'numeric', timeZone: 'UTC' });
  }

  function card(a) {
    var dateText = formatDate(a.date);
    return '<article class="blog-card">' +
      '<div class="blog-card__media" aria-hidden="true">' + (a.image ? '<img src="' + esc(a.image) + '" alt="" loading="lazy">' : '') + '</div>' +
      '<div class="blog-card__body">' +
      '<h2 class="blog-card__title"><a class="blog-card__link" href="article.html?id=' + encodeURIComponent(a.id) + '">' + esc(a.title) + '</a></h2>' +
      (a.intro ? '<p class="blog-card__intro">' + esc(a.intro) + '</p>' : '') +
      (dateText ? '<p class="blog-card__meta"><time datetime="' + esc(a.date) + '">' + esc(dateText) + '</time></p>' : '') +
      '<span class="blog-card__more" aria-hidden="true">Read guide →</span>' +
      '</div></article>';
  }

  function feature(a) {
    var dateText = formatDate(a.date);
    return '<article class="blog-feature">' +
      '<div class="blog-feature__media" aria-hidden="true">' + (a.image ? '<img src="' + esc(a.image) + '" alt="">' : '') + '</div>' +
      '<div class="blog-feature__body">' +
      '<h2 class="blog-feature__title"><a class="blog-card__link" href="article.html?id=' + encodeURIComponent(a.id) + '">' + esc(a.title) + '</a></h2>' +
      (a.intro ? '<p class="blog-card__intro">' + esc(a.intro) + '</p>' : '') +
      (dateText ? '<p class="blog-card__meta"><time datetime="' + esc(a.date) + '">' + esc(dateText) + '</time></p>' : '') +
      '<span class="blog-card__more" aria-hidden="true">Read guide →</span>' +
      '</div></article>';
  }

  var TOPIC_ORDER = ['Lab reports', 'Storage', 'Lab supplies'];

  function initBlog(el) {
    var list = all();
    var bar = document.querySelector('[data-blog-topics]');
    var topics = TOPIC_ORDER.filter(function (t) {
      return list.some(function (a) { return a.topic === t; });
    });
    var current = new URLSearchParams(window.location.search).get('topic');
    if (topics.indexOf(current) < 0) current = '';

    function render() {
      var shown = current ? list.filter(function (a) { return a.topic === current; }) : list;
      el.innerHTML = (shown.length ? feature(shown[0]) : '') +
        (shown.length > 1 ? '<div class="blog-grid">' + shown.slice(1).map(card).join('') + '</div>' : '');
      if (bar) {
        Array.prototype.forEach.call(bar.children, function (b) {
          b.setAttribute('aria-pressed', (b.getAttribute('data-topic') || '') === current ? 'true' : 'false');
        });
      }
    }

    if (bar) {
      bar.innerHTML = ['All'].concat(topics).map(function (t) {
        return '<button type="button" class="shop__cat" aria-pressed="false" data-topic="' + (t === 'All' ? '' : esc(t)) + '">' + esc(t) + '</button>';
      }).join('');
      if (topics.length < 1) bar.hidden = true;
      bar.addEventListener('click', function (e) {
        var b = e.target.closest('button[data-topic]');
        if (!b) return;
        current = b.getAttribute('data-topic');
        var u = new URL(window.location.href);
        if (current) u.searchParams.set('topic', current); else u.searchParams.delete('topic');
        history.replaceState(null, '', u.pathname + u.search + u.hash);
        render();
      });
    }
    render();
  }

  function initShop() {
    var grid = document.querySelector('[data-best-sellers]');
    if (!grid || !window.Products) return;
    var items = window.Products.getBestSellers(4).map(window.Products.renderProductCard);
    while (items.length < 4) items.push(window.Products.renderEmptySlot());
    grid.innerHTML = items.join('');
  }

  function initTerms() {
    var sec = document.querySelector('[data-lab-terms]');
    if (!sec) return;
    var terms = Array.isArray(window.LAB_TERMS) ? window.LAB_TERMS : [];
    if (!terms.length) { sec.remove(); return; }
    sec.querySelector('[data-lab-terms-list]').innerHTML = terms.map(function (t) {
      return '<details class="accordion"><summary class="accordion__summary"><span>' + esc(t.term) + '</span><span class="accordion__icon" aria-hidden="true"></span></summary><div class="accordion__content"><p>' + esc(t.text) + '</p></div></details>';
    }).join('');
  }

  function notFound(el) {
    document.title = 'Article not found | Peptide Store UK';
    el.innerHTML = '<section class="art-missing"><div class="container">' +
      '<h1 class="art-missing__text">Article not found.</h1>' +
      '<a href="blog.html">All guides</a></div></section>';
  }

  function initArticle(el) {
    var list = all();
    var id = new URLSearchParams(window.location.search).get('id');
    var a = id == null ? list[0] : list.filter(function (x) { return x.id === id; })[0];
    if (!a) { notFound(el); return; }
    document.title = a.title + ' | Peptide Store UK';

    var html = '<article><header class="art-head"><div class="container"><div class="art-head__inner">' +
      '<h1 class="art-head__title">' + esc(a.title) + '</h1>';
    if (a.intro) html += '<p class="art-head__intro">' + esc(a.intro) + '</p>';
    var dateText = formatDate(a.date);
    var author = a.author ? esc(a.author) : '';
    var timeHtml = dateText ? '<time datetime="' + esc(a.date) + '">' + esc(dateText) + '</time>' : '';
    if (author || timeHtml) {
      html += '<p class="art-head__meta">' + author + (author && timeHtml ? ' &middot; ' : '') + timeHtml + '</p>';
    }
    html += '</div></div></header>';

    html += '<div class="container"><div class="art-visual" aria-hidden="true"><div class="art-card">' +
      '<p class="art-card__title">Lab report</p>' +
      '<div class="art-card__rows"><div class="art-card__bars"><span></span><span></span></div>' +
      '<div class="art-card__bars"><span></span><span></span></div>' +
      '<div class="art-card__bars"><span></span><span></span></div></div>' + CHART + '</div></div></div>';

    var secs = Array.isArray(a.sections) ? a.sections : [];
    if (secs.length) {
      html += '<nav class="art-toc" aria-label="In this guide"><div class="container"><ul class="art-toc__list">' +
        secs.map(function (s) {
          return '<li><a class="art-toc__link" href="#' + esc(s.id) + '">' + esc(s.heading) + '</a></li>';
        }).join('') + '</ul></div></nav>';
    }

    html += '<div class="art-body"><div class="container"><div class="art-body__col">';
    secs.forEach(function (s) {
      html += '<h2 id="' + esc(s.id) + '">' + esc(s.heading) + '</h2>';
      (Array.isArray(s.body) ? s.body : []).forEach(function (p) { html += '<p>' + esc(p) + '</p>'; });
    });
    var prod = a.productId != null && window.Products ? window.Products.getById(a.productId) : null;
    html += '<div class="art-product">' + (prod ? window.Products.renderProductCard(prod) : (window.Products ? window.Products.renderEmptySlot() : '')) + '</div>';
    html += '<p class="art-ruo">For laboratory research use only. Not for human or veterinary use. Not a medicine, food or cosmetic. 18+.</p>';
    html += '</div></div></div></article>';

    var more = list.filter(function (x) { return x.id !== a.id; }).slice(0, 2);
    if (more.length) {
      html += '<section class="art-more"><div class="container"><h2 class="art-more__title">Keep reading</h2>' +
        '<div class="guide-list">' + more.map(row).join('') + '</div></div></section>';
    }
    el.innerHTML = html;

    if (window.location.hash) {
      var t = document.getElementById(decodeURIComponent(window.location.hash.slice(1)));
      if (t) t.scrollIntoView();
    }
  }

  function init() {
    var b = document.querySelector('[data-blog-list]');
    if (b) { initBlog(b); initShop(); initTerms(); }
    var a = document.querySelector('[data-article]');
    if (a) initArticle(a);
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
