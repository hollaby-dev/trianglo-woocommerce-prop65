/**
 * Product page notice (Woo/DisplayAdapter.php): notice of the chosen variation, and the type
 * mention at least as large as the price (VerpackDG par. 47). Loaded by WordPress in the footer.
 */
(function ($) {
  'use strict';
  function priceOf(notice) {
    var scope = notice.closest('.summary, .product, .wp-block-group, main') || document;
    return scope.querySelector('p.price, .wc-block-components-product-price, .wp-block-woocommerce-product-price');
  }
  function sizeMentions() {
    document.querySelectorAll('.cfb-notice').forEach(function (notice) {
      var price = priceOf(notice);
      if (!price) { return; }
      var size = parseFloat(getComputedStyle(price).fontSize);
      notice.querySelectorAll('.cfb-notice__mention[data-cfb-size="price"]').forEach(function (m) {
        if (parseFloat(getComputedStyle(m).fontSize) < size) { m.style.fontSize = size + 'px'; }
      });
    });
  }
  var initial = {};
  document.querySelectorAll('.cfb-notice').forEach(function (n) { initial[n.id] = { html: n.innerHTML, hidden: n.hidden }; });
  $(document).on('found_variation', 'form.variations_form', function (event, variation) {
    var product = String($(this).data('product_id'));
    document.querySelectorAll('.cfb-notice[data-cfb-product="' + product + '"]').forEach(function (n) {
      var html = variation && variation[n.getAttribute('data-cfb-key')] ? variation[n.getAttribute('data-cfb-key')] : '';
      n.innerHTML = html.split('-notice-' + product + '-variation').join('-notice-' + product + '-' + n.id.split('-').pop());
      n.hidden = html === '';
    });
    sizeMentions();
  });
  $(document).on('reset_data', 'form.variations_form', function () {
    var product = String($(this).data('product_id'));
    document.querySelectorAll('.cfb-notice[data-cfb-product="' + product + '"]').forEach(function (n) {
      if (initial[n.id]) { n.innerHTML = initial[n.id].html; n.hidden = initial[n.id].hidden; }
    });
  });
  $(sizeMentions);
})(jQuery);
