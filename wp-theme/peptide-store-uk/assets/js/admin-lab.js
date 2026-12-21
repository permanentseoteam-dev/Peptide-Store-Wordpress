(function ($) {
  'use strict';

  $(document).on('click', '[data-psuk-coa-pick]', function (e) {
    e.preventDefault();
    var $input = $('#_psuk_coa_url');
    var frame = wp.media({ multiple: false });
    frame.on('select', function () {
      var file = frame.state().get('selection').first().toJSON();
      $input.val(file.url).trigger('change');
    });
    frame.open();
  });
})(jQuery);
