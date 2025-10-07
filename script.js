
document.addEventListener("DOMContentLoaded", () => {
  const buttons = document.querySelectorAll(".add-to-cart");

  buttons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const product = {
        name: btn.dataset.name,
        price: btn.dataset.price,
        img: btn.dataset.img
      };

      localStorage.setItem("cartItem", JSON.stringify(product));
      window.location.href = "addtocart.html";
    });
  });
});
