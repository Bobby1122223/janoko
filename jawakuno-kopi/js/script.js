// Toggle class active untuk hamburger menu
const navbarNav = document.querySelector('.navbar-nav');

// ketika hamburger menu di klik
document.querySelector('#hamburger-menu').onclick = (e) => {
  e.preventDefault();
  e.stopPropagation();

  navbarNav.classList.toggle('active');
};

// Toggle class active untuk search form
const searchForm = document.querySelector('.search-form');
const searchBox = document.querySelector('#search-box');

document.querySelector('#search-button').onclick = (e) => {
  e.preventDefault();
  e.stopPropagation();

  searchForm.classList.toggle('active');
  searchBox.focus();
};

// Toggle class active untuk shopping cart
const shoppingCart = document.querySelector('.shopping-cart');
const shoppingCartButton = document.querySelector('#shopping-cart-button');

shoppingCartButton.onclick = (e) => {
  e.preventDefault();
  e.stopPropagation();

  shoppingCart.classList.toggle('active');
};

// klik di dalam shopping cart tidak menutup
shoppingCart.addEventListener('click', function (e) {
  e.stopPropagation();
});

// Klik di luar elemen
const hm = document.querySelector('#hamburger-menu');
const sb = document.querySelector('#search-button');
const sc = document.querySelector('#shopping-cart-button');

document.addEventListener('click', function (e) {

  // navbar
  if (!hm.contains(e.target) && !navbarNav.contains(e.target)) {
    navbarNav.classList.remove('active');
  }

  // search form
  if (!sb.contains(e.target) && !searchForm.contains(e.target)) {
    searchForm.classList.remove('active');
  }

  // shopping cart
  if (!sc.contains(e.target) && !shoppingCart.contains(e.target)) {
    shoppingCart.classList.remove('active');
  }

});

// REMOVE ITEM CART
const removeButtons = document.querySelectorAll('.remove-item');

removeButtons.forEach((button) => {
  button.addEventListener('click', function (e) {
    e.preventDefault();
    e.stopPropagation();

    // hapus item cart
    const cartItem = this.closest('.cart-item');

    if (cartItem) {
      cartItem.remove();
    }
  });
});

// Modal Box
const itemDetailButtons = document.querySelectorAll('.item-detail-button');

itemDetailButtons.forEach((btn) => {
  btn.onclick = (e) => {
    e.preventDefault();

    const modalId = btn.dataset.modal;
    const modal = document.getElementById(modalId);

    modal.style.display = 'flex';

    // tombol close
    modal.querySelector('.close-icon').onclick = (e) => {
      e.preventDefault();
      modal.style.display = 'none';
    };

    // klik luar modal
    window.onclick = (e) => {
      if (e.target == modal) {
        modal.style.display = 'none';
      }
    };
  };
});