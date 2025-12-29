    const types = ["Camisetas", "Cascos", "Chaquetas", "Pantalones", "Guantes", "Calzado", "Gafas", "Gorras", "Bolsos", "Monos"];
    let products = [];
    const cart = [];

    fetch('productos_array.php')
      .then(res => res.json())
      .then(data => {
        products = data;
        renderProductsGrouped();
        renderCart();
      });

    function renderProductsGrouped() {
      const container = document.getElementById("products-section");
      container.innerHTML = "";
      types.forEach(type => {
        const section = document.createElement("div");
        section.className = "section";
        section.innerHTML = `<h2>${type}</h2>`;
        const grid = document.createElement("div");
        grid.className = "product-grid";

        products.filter(p => p.type === type).forEach(product => {
          const el = document.createElement("div");
          el.className = "product";
          el.innerHTML = `
            <img src="${product.image}" alt="${product.name}" />
            <h3>${product.name}</h3>
            <p>${product.price}€</p>
            <button onclick="addToCart('${product.id}')">Añadir</button>
          `;
          grid.appendChild(el);
        });

        section.appendChild(grid);
        container.appendChild(section);
      });
    }

    function addToCart(productId) {
      const product = products.find(p => p.id === productId);
      const item = cart.find(c => c.id === productId);
      if (item) {
        item.quantity += 1;
      } else {
        cart.push({ ...product, quantity: 1 });
      }
      renderCart();
    }

    function updateQuantity(id, amount) {
      const item = cart.find(c => c.id === id);
      if (!item) return;
      item.quantity += amount;
      if (item.quantity <= 0) {
        cart.splice(cart.indexOf(item), 1);
      }
      renderCart();
    }

    function renderCart() {
      const sidebar = document.getElementById("sidebar");
      const cartEl = document.getElementById("cart");
      const summary = document.getElementById("cart-summary");
      const paymentForm = document.getElementById("payment-form");
      const cartView = document.getElementById("cart-view");

      if (cart.length === 0) {
        sidebar.style.display = "none";
        paymentForm.style.display = "none";
        cartView.style.display = "block";
        return;
      }

      sidebar.style.display = "flex";
      cartEl.innerHTML = "";
      cart.forEach(item => {
        const el = document.createElement("div");
        el.className = "cart-item";
        el.innerHTML = `
          <strong>${item.name}</strong>
          <p>${item.price}€ x ${item.quantity}</p>
          <div class="quantity">
            <button onclick="updateQuantity('${item.id}', -1)">-</button>
            <button onclick="updateQuantity('${item.id}', 1)">+</button>
          </div>
        `;
        cartEl.appendChild(el);
      });

      const total = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
      summary.innerHTML = `<p><strong>Total:</strong> ${total.toFixed(2)}€</p>`;
    }

    function mostrarFormulario() {
      document.getElementById("cart-view").style.display = "none";
      document.getElementById("payment-form").style.display = "block";
    }

    function pagar() {
      const nombre = document.getElementById("nombre").value.trim();
      const tarjeta = document.getElementById("tarjeta").value.trim();
      const vencimiento = document.getElementById("vencimiento").value.trim();
      const cvv = document.getElementById("cvv").value.trim();

      if (!nombre || !tarjeta || !vencimiento || !cvv) {
        alert("Completa todos los campos de pago.");
        return;
      }

      alert("¡Compra realizada con éxito!");
      cart.length = 0;
      document.getElementById("payment-form").style.display = "none";
      document.getElementById("cart-view").style.display = "block";
      renderCart();
      document.getElementById("payment-form").reset();
    }
     // Modal de imagen ampliada
const modal = document.getElementById("modalImagen");
const modalImg = modal.querySelector("img");

document.addEventListener("click", (e) => {
  if (e.target.matches(".product img")) {
    modalImg.src = e.target.src;
    modal.classList.add("show");
  } else if (e.target === modal) {
    modal.classList.remove("show");
  }
});