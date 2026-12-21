(function ($) {
  'use strict';

  /* Quantity step buttons. */
  $(document).on('click', '[data-qty-step]', function () {
    var $b = $(this);
    var $i = $b.closest('.qty').find('input.qty__value');
    if (!$i.length || $i.prop('readonly')) return;
    var min = parseFloat($i.attr('min')) || 1;
    var max = parseFloat($i.attr('max')) || 99;
    var v = (parseFloat($i.val()) || min) + Number($b.attr('data-qty-step'));
    $i.val(Math.min(max, Math.max(min, v))).trigger('change');
  });

  /* Size buttons drive the hidden vial-size select. */
  $('.variations_form').each(function () {
    var $form = $(this);
    var $sel = $form.find('select[name="attribute_pa_vial-size"]');
    var $btns = $form.find('[data-psuk-size]');
    var $price = $form.closest('.summary, .pp-info').find('> p.price, > .price').first();
    var priceHtml = $price.html();
    if (!$sel.length || !$btns.length) return;

    function sync() {
      var v = $sel.val();
      $btns.each(function () {
        this.setAttribute('aria-pressed', String(this.getAttribute('data-psuk-size') === v));
      });
    }

    $btns.on('click', function () {
      $sel.val(this.getAttribute('data-psuk-size')).trigger('change');
    });
    $form.on('found_variation', function (e, variation) {
      sync();
      if ($price.length && variation && variation.price_html) $price.html($('<div>').html(variation.price_html).find('.price').html() || variation.price_html);
    });
    $form.on('reset_data hide_variation', function () {
      sync();
      if ($price.length && priceHtml) $price.html(priceHtml);
    });

    sync();
    if (!$sel.val()) $btns.first().trigger('click');
  });
})(jQuery);
