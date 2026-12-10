/* QuickPOS: monthly / yearly pricing toggle. Without JavaScript the monthly prices are shown. */
(function () {
  'use strict';

  /* Monthly / yearly pricing toggle -------------------------------------- */
  var billingButtons = document.querySelectorAll('.billing__btn');
  var prices = document.querySelectorAll('.plan__price[data-monthly]');
  billingButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var mode = btn.getAttribute('data-billing');
      billingButtons.forEach(function (other) {
        var on = other === btn;
        other.classList.toggle('is-active', on);
        other.setAttribute('aria-pressed', String(on));
      });
      prices.forEach(function (price) {
        var value = Number(price.getAttribute('data-' + mode));
        price.querySelector('.plan__amount').textContent = value.toLocaleString('en-US');
      });
    });
  });
})();
