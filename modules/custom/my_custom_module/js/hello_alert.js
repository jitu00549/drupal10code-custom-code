(function ($, Drupal) {
  Drupal.behaviors.helloAlert = {
    attach: function (context, settings) {
      alert('Hello! This page opened in a new tab.');
    }
  };
})(jQuery, Drupal);
