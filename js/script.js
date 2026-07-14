const navbarNav = document.querySelector(".navbar-nav");
const hamburgerMenu = document.querySelector("#hamburger-menu");

if (hamburgerMenu && navbarNav) {
  hamburgerMenu.onclick = (e) => {
    e.preventDefault();
    e.stopPropagation();

    navbarNav.classList.toggle("active");
  };
}


const shoppingCart = document.querySelector(".shopping-cart");
const shoppingCartButton = document.querySelector("#shopping-cart-button");

if (shoppingCart && shoppingCartButton) {
  shoppingCartButton.onclick = (e) => {
    e.preventDefault();
    shoppingCart.classList.toggle("active");
  };
}

// Klik di luar elemen
const hm = document.querySelector("#hamburger-menu");
const sc = document.querySelector("#shopping-cart-button");

document.addEventListener("click", function (e) {

    console.log("klik");

    if (
        shoppingCart &&
        shoppingCartButton &&
        !shoppingCartButton.contains(e.target) &&
        !shoppingCart.contains(e.target)
    ) {
        console.log("tutup cart");
        shoppingCart.classList.remove("active");
    }

});

// Modal Box
const itemDetailButtons = document.querySelectorAll(".item-detail-button");

const modals = document.querySelectorAll(".modal");

itemDetailButtons.forEach((btn) => {
  btn.onclick = (e) => {
    e.preventDefault();

    const modalId = btn.getAttribute("href");

    console.log(modalId);

    document.querySelector(modalId).style.display = "flex";
  };
});

document.querySelectorAll(".close-icon").forEach((btn) => {
  btn.onclick = (e) => {
    e.preventDefault();

    btn.closest(".modal").style.display = "none";
  };
});
