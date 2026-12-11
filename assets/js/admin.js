/* Child's Play GTA admin */
(function ($) {
  'use strict';
  $(function () {
    $('#sideToggle').on('click', function () {
      var open = $('#adminSide').toggleClass('open').hasClass('open');
      $(this).attr('aria-expanded', open);
    });
    // Clickable table rows
    $(document).on('click', 'tr[data-href]', function (e) {
      if ($(e.target).closest('a,button,input,select,label').length) return;
      window.location = $(this).data('href');
    });
    // Confirm destructive actions
    $(document).on('submit', 'form[data-confirm]', function (e) {
      if (!window.confirm($(this).data('confirm'))) e.preventDefault();
    });
    // Auto-submit filters on select change
    $('form.auto-filter').on('change', 'select', function () { this.form.submit(); });
  });
})(jQuery);
