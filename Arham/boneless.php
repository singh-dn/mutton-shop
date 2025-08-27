<?php
include 'db.php';

// Fetch only products where category is 'bone-in'
$query = "SELECT * FROM products WHERE category = 'boneless' ORDER BY id ASC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html><head>
<link crossorigin="" href="https://fonts.gstatic.com/" rel="preconnect"/>
<link as="style" href="https://fonts.googleapis.com/css2?display=swap&amp;family=Noto+Sans%3Awght%40400%3B500%3B700%3B900&amp;family=Plus+Jakarta+Sans%3Awght%40400%3B500%3B700%3B800" onload="this.rel='stylesheet'" rel="stylesheet"/>
<meta charset="utf-8"/>
<title>Super Mutton Shop</title>
<link rel="stylesheet" href="style.css">
<link href="data:image/x-icon;base64," rel="icon" type="image/x-icon"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap');
</style>
</head>
<body class="bg-white font-sans">
  <div class="relative flex size-full min-h-screen flex-col group/design-root overflow-x-hidden">
    <div class="layout-container flex h-full grow flex-col">
 <?php include "header.php"; ?>
    <div class="px-4 sm:px-10 md:px-20 lg:px-40 flex flex-1 justify-center py-8 sm:py-12">
      <div class="layout-content-container flex flex-col max-w-screen-xl w-full flex-1">
        <!-- Page Title -->
        <div class="p-4 mb-4">
          <h1 class="text-2xl sm:text-3xl font-bold text-[#181111]">Our Menu</h1>
          <p class="text-sm sm:text-base text-[#886364]">Explore our selection of fresh, high-quality mutton products.</p>
        </div>

        <!-- All Products -->
        <h2 class="text-lg sm:text-xl font-bold text-[#181111] px-4 pb-2">Boneless Products</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 p-4">
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
    <div class="bg-white rounded-xl shadow-sm border hover:shadow-lg transition-all duration-200 flex flex-col overflow-hidden">
  <!-- Product Image -->
  <img src="images/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>" class="w-full h-auto object-cover aspect-square" />

  <!-- Product Details -->
  <div class="p-4 flex flex-col gap-2 flex-grow">
    <p class="text-base sm:text-lg font-semibold text-[#181111]"><?= htmlspecialchars($row['name']) ?></p>
    
    <p class="text-[#e92932] text-sm sm:text-base font-bold">₹<?= number_format($row['price'], 2) ?> / kg</p>

    <label for="weight-<?= $row['id'] ?>" class="text-sm mt-2">Weight:</label>
    <select id="weight-<?= $row['id'] ?>" class="w-full border border-gray-300 rounded px-2 py-1 text-sm sm:text-base">
      <option value="500">500g</option>
      <option value="1000">1kg</option>
    </select>

    <button
      class="mt-3 w-full px-4 py-2 bg-[#e92932] hover:bg-[#c91822] text-white text-sm sm:text-base font-medium rounded"
      onclick="addToCart(<?= $row['id'] ?>, '<?= addslashes($row['name']) ?>', <?= $row['price'] ?>, document.getElementById('weight-<?= $row['id'] ?>').value)">
      Add to Cart
    </button>
  </div>
</div>

          <?php endwhile; ?>
        </div>
      </div>
    </div>
    

    <?php include 'footer.php'; ?>
  </div>
  
  <!-- Cart Overlay -->
<div id="cartOverlay" class="fixed inset-0 bg-black bg-opacity-40 backdrop-blur-sm hidden z-40 transition-opacity duration-300" onclick="toggleCart(false)"></div>

<!-- Side Cart Panel with Enhanced Design -->
<div id="cartPanel" class="fixed right-0 top-0 w-full sm:w-[400px] max-w-full h-full bg-white shadow-2xl transform translate-x-full transition-transform duration-500 ease-in-out z-50 flex flex-col">

  <!-- Header -->
  <div class="flex items-center justify-between px-6 py-4 border-b bg-[#fef6f7]">
    <h2 class="text-xl font-bold text-[#432c2d]">🛒 Your Cart</h2>
    <button onclick="toggleCart(false)" class="text-[#e92933] text-3xl font-bold hover:scale-125 transition-transform">&times;</button>
  </div>

  <!-- Items -->
  <div id="cartItems" class="p-4 flex-1 overflow-y-auto bg-white">
    <!-- Cart items injected here -->
  </div>

  <!-- Footer -->
  <div class="p-4 border-t bg-[#fef6f7]">
    <div class="flex justify-between text-lg font-semibold mb-4 text-[#432c2d]">
      <span>Total:</span>
      <span id="cartTotal">₹0</span>
    </div>
    <a href="checkout.php"><button class="w-full py-3 rounded-lg bg-[#e92933] text-white font-bold text-center hover:bg-[#c51e2a] transition duration-300">
      Proceed to Checkout
    </button></a>
  </div>
</div>


  <!-- JS for Cart -->
<script>
  function getCart() {
    return JSON.parse(localStorage.getItem('cart')) || [];
  }

  function saveCart(cart) {
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();
  }

  function getCartCount() {
    const cart = getCart();
    // Count total quantity instead of just items length
    return cart.reduce((sum, item) => sum + (item.quantity || 1), 0);
  }

  function updateCartCount() {
    const count = getCartCount();
    const badge = document.getElementById('cart-count') || document.getElementById('myCartCount');
    if (badge) badge.textContent = count;
  }

  function addToCart(id, name, pricePerKg, weight) {
    weight = parseInt(weight); // Ensure number
    let adjustedPrice = (weight === 500) ? (pricePerKg / 2) : pricePerKg;
    const formattedWeight = weight + "g";

    let cart = getCart();

    // Check if the same item & weight already exists, then just increase quantity
    const existingIndex = cart.findIndex(item => item.id === id && item.weight === formattedWeight);
    if (existingIndex !== -1) {
      cart[existingIndex].quantity += 1;
      cart[existingIndex].price = parseFloat((adjustedPrice * cart[existingIndex].quantity).toFixed(2));
    } else {
      cart.push({
        id,
        name,
        weight: formattedWeight,
        price: parseFloat(adjustedPrice.toFixed(2)),
        quantity: 1
      });
    }

    saveCart(cart);
    // alert(`${name} (${formattedWeight}) added to cart for ₹${adjustedPrice.toFixed(2)}.`);

    renderCart(); // Update side cart if open
  }

  function removeFromCart(index) {
    const cart = getCart();
    cart.splice(index, 1);
    saveCart(cart);
    renderCart();
  }

  // Increase quantity of an item
  function increaseQuantity(index) {
    const cart = getCart();
    cart[index].quantity += 1;
    // Calculate price per unit
    const unitPrice = cart[index].price / (cart[index].quantity - 1);
    cart[index].price = parseFloat((unitPrice * cart[index].quantity).toFixed(2));
    saveCart(cart);
    renderCart();
  }

  // Decrease quantity of an item
  function decreaseQuantity(index) {
    const cart = getCart();
    if (cart[index].quantity > 1) {
      cart[index].quantity -= 1;
      const unitPrice = cart[index].price / (cart[index].quantity + 1);
      cart[index].price = parseFloat((unitPrice * cart[index].quantity).toFixed(2));
      saveCart(cart);
      renderCart();
    } else {
      // If quantity is 1, remove the item
      removeFromCart(index);
    }
  }

  function renderCart() {
    const cart = getCart();
    const cartItemsDiv = document.getElementById("cartItems");
    const cartTotal = document.getElementById("cartTotal");
    cartItemsDiv.innerHTML = '';
    let total = 0;

    cart.forEach((item, i) => {
      total += item.price;

      const el = document.createElement("div");
      el.className = "flex justify-between items-center bg-gray-100 p-3 rounded-lg";

      el.innerHTML = `
        <div>
          <span class="font-bold text-sm text-[#432c2d]">${item.name}</span><br>
          <span class="text-xs text-gray-500">${item.weight} - ₹${(item.price / item.quantity).toFixed(2)} each</span><br>
          <div class="flex items-center space-x-2 mt-1">
            <button onclick="decreaseQuantity(${i})" class="px-2 py-1 text-sm bg-red-400 text-white rounded">-</button>
            <span>${item.quantity}</span>
            <button onclick="increaseQuantity(${i})" class="px-2 py-1 text-sm bg-red-400 text-white rounded">+</button>
          </div>
        </div>
        <div class="text-right">
          <span class="text-sm font-bold text-[#432c2d]">₹${item.price.toFixed(2)}</span><br/>
          <button onclick="removeFromCart(${i})" class="text-xs text-red-600 hover:underline">Remove</button>
        </div>
      `;
      cartItemsDiv.appendChild(el);
    });

    cartTotal.textContent = `₹${total.toFixed(2)}`;
    updateCartCount();
  }

  function toggleCart(show) {
    const panel = document.getElementById('cartPanel');
    const overlay = document.getElementById('cartOverlay');
    if (show) {
      panel.classList.remove('translate-x-full');
      overlay.classList.remove('hidden');
    } else {
      panel.classList.add('translate-x-full');
      overlay.classList.add('hidden');
    }
    renderCart();
  }

  // Initialize cart badge
  document.addEventListener('DOMContentLoaded', () => {
    updateCartCount();
  });
</script>



</body>
</html>
