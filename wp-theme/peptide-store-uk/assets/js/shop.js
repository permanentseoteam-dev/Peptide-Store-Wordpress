(function () {
  'use strict';

  var form = document.querySelector('form[data-psuk-filters]');
  if (!form) return;

  var apply = form.querySelector('[data-filter-apply]');
  if (apply) apply.hidden = true;

  form.addEventListener('change', function (e) {
    if (!e.target.closest('input, select')) return;
    if (form.requestSubmit) form.requestSubmit();
    else form.submit();
  });
})();
