function addToCart(productId) {
  fetch("cart.php?action=add&product_id=" + productId)
    .then(res => res.json())
    .then(data => {
      alert(data.message);
      document.getElementById("cartCount").innerText = data.cartCount;
    });
}

function toggleLike(productId) {
  fetch("like.php?product_id=" + productId)
    .then(res => res.json())
    .then(data => {
      alert(data.message);
    });
}

function handleSearch() {
  let input = document.getElementById("searchInput").value.toLowerCase();
  let products = document.querySelectorAll(".product-card");

  products.forEach(card => {
    let name = card.querySelector("h3").innerText.toLowerCase();
    card.style.display = name.includes(input) ? "block" : "none";
  });
}
