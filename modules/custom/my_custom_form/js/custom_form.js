// Example: simple animation on submit
(function ($, Drupal) {
  Drupal.behaviors.customForm = {
    attach: function (context, settings) {
      $('#my_custom_form', context).once('customForm').submit(function () {
        $(this).fadeOut(500);
      });
    }
  };
})(jQuery, Drupal);
