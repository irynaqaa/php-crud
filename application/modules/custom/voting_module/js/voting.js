(function ($, Drupal) {
  Drupal.behaviors.votingBehavior = {
    attach: function (context, settings) {
      $('#voting-form').once('voting').on('submit', function (e) {
        e.preventDefault();
        // Handle AJAX submission to the API.
        // ... (implementation to be added)
      });
    }
  };
})(jQuery, Drupal);
