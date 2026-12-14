// Mobile menu
function toggleMobileMenu() {
  document.getElementById('mobileMenu').classList.toggle('active');
}

document.addEventListener('DOMContentLoaded', function () {
  var buttons = document.querySelectorAll('.filter-btn');
  var cards = document.querySelectorAll('#productGrid .product-card');
  var noResults = document.getElementById('noResults');
  var mobileMenu = document.getElementById('mobileMenu');

  // Products are rendered by Laravel; JS only shows / hides them.
  // filter = "all" | a category slug | "new"
  function applyFilter(filter) {
    var visible = 0;

    buttons.forEach(function (b) {
      b.classList.toggle('active', b.dataset.filter === filter);
    });

    cards.forEach(function (card) {
      var show = filter === 'all'
        || (filter === 'new' ? card.dataset.new === '1' : card.dataset.category === filter);
      card.hidden = !show;
      if (show) visible++;
    });

    var active = document.querySelector('.filter-btn.active');
    var label = document.getElementById('filterLabel');
    if (label) label.textContent = active ? active.textContent : 'New Arrivals';
    if (filterMenu) filterMenu.open = false;

    if (noResults) noResults.hidden = visible !== 0;
  }

  var filterMenu = document.getElementById('filterMenu');
  var modal = document.getElementById('productModal');

  document.getElementById('themeBtn').addEventListener('click', function () {
    var next = document.documentElement.dataset.theme === 'light' ? 'dark' : 'light';
    var apply = function () { document.documentElement.dataset.theme = next; };
    if (document.startViewTransition) document.startViewTransition(apply);
    else apply();
    try { localStorage.setItem('theme', next); } catch (e) {}
  });

  function openDetail(card) {
    function copy(id, selector) {
      var source = card.querySelector(selector);
      document.getElementById(id).innerHTML = source ? source.innerHTML : '';
    }
    var image = card.querySelector('.product-image').cloneNode(true);
    document.getElementById('mImage').replaceChildren(image);
    copy('mCategory', '.product-category');
    copy('mName', '.product-name');
    copy('mMeta', '.product-meta');
    copy('mPrice', '.product-price');
    copy('mBuy', '.mobile-buy-btn');
    document.getElementById('mStock').textContent =
      card.dataset.stock > 0 ? 'Stock: ' + card.dataset.stock : 'Sold Out';
    modal.showModal();
  }

  cards.forEach(function (card) {
    card.addEventListener('click', function (e) {
      if (!e.target.closest('a')) openDetail(card);
    });
    card.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' && e.target === card) openDetail(card);
    });
  });

  if (modal) {
    modal.addEventListener('click', function (e) {
      if (e.target === modal || e.target.closest('.modal-close')) modal.close();
    });
  }

  document.addEventListener('click', function (e) {
    if (filterMenu && !filterMenu.contains(e.target)) filterMenu.open = false;
  });

  // every element with data-filter (buttons, nav links, footer links)
  document.querySelectorAll('[data-filter]').forEach(function (el) {
    el.addEventListener('click', function () {
      applyFilter(el.dataset.filter);
      if (mobileMenu) mobileMenu.classList.remove('active');
    });
  });

  // close the mobile menu after tapping any other link
  document.querySelectorAll('#mobileMenu a').forEach(function (a) {
    a.addEventListener('click', function () { mobileMenu.classList.remove('active'); });
  });
});
