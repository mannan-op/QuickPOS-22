/* QuickPOS: contact form helpers (character counter, focus on the error summary). */
(function () {
  'use strict';

  /* Message character counter -------------------------------------------- */
  var message = document.getElementById('message');
  var counter = document.getElementById('message-count');
  if (message && counter) {
    var update = function () { counter.textContent = String(message.value.length); };
    message.addEventListener('input', update);
    update();
  }

  /* After a failed submit, move focus to the error summary --------------- */
  var alertBox = document.getElementById('form-alert');
  if (alertBox) { alertBox.focus({ preventScroll: true }); }
})();
