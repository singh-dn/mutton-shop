<?php
// checkout.php
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8"/>
  <title>Checkout | Fresh Cuts</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
</head>
<body class="bg-[#fcf8f8] font-sans">
<div class="relative flex size-full min-h-screen flex-col bg-[#fcf8f8] group/design-root overflow-x-hidden" style="--radio-dot-svg: url('data:image/svg+xml,%3csvg viewBox=%270 0 16 16%27 fill=%27rgb(233,41,50)%27 xmlns=%27http://www.w3.org/2000/svg%27%3e%3ccircle cx=%278%27 cy=%278%27 r=%273%27/%3e%3c/svg%3e'); --select-button-svg: url('data:image/svg+xml,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2724px%27 height=%2724px%27 fill=%27rgb(153,77,81)%27 viewBox=%270 0 256 256%27%3e%3cpath d=%27M181.66,170.34a8,8,0,0,1,0,11.32l-48,48a8,8,0,0,1-11.32,0l-48-48a8,8,0,0,1,11.32-11.32L128,212.69l42.34-42.35A8,8,0,0,1,181.66,170.34Zm-96-84.68L128,43.31l42.34,42.35a8,8,0,0,0,11.32-11.32l-48-48a8,8,0,0,0-11.32,0l-48,48A8,8,0,0,0,85.66,85.66Z%27%3e%3c/path%3e%3c/svg%3e'); font-family: &quot;Plus Jakarta Sans&quot;, &quot;Noto Sans&quot;, sans-serif;">
<div class="layout-container flex h-full grow flex-col">
<?php include "header.php";?>
<main class="px-40 flex flex-1 justify-center py-10 bg-gray-50">
<div class="layout-content-container flex flex-col w-full max-w-3xl py-8">
<div class="flex flex-wrap justify-between items-center gap-3 p-4 mb-8">
<h1 class="text-[#1b0e0e] tracking-tight text-4xl font-bold leading-tight">Checkout</h1>
</div>
<div id="cart-summary" class="p-4 mt-4 bg-white border rounded shadow"></div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-8 p-4">
<section class="md:col-span-2">
<h2 class="text-[#1b0e0e] text-xl font-bold leading-tight tracking-[-0.015em] mb-4">1. Pickup Time</h2>
<div class="flex flex-col gap-4">
<label class="flex flex-col">
<span class="text-sm font-medium text-[#1b0e0e] mb-1">Select a Date &amp; Time</span>
<select id="pickup-slot" class="form-select flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-[#1b0e0e] focus:outline-0 focus:ring-2 focus:ring-[#e92933] border border-[#e7d0d1] bg-white focus:border-[#e92933] h-12 bg-[image:--select-button-svg] placeholder:text-[#994d51] px-3 py-2.5 text-base font-normal leading-normal">
<option disabled="" selected="" value="">Choose a time slot</option>
<option value="today-10-11">Today, 10:00 AM - 11:00 AM</option>
<option value="today-11-12">Today, 11:00 AM - 12:00 PM</option>
<option value="tomorrow-10-11">Tomorrow, 10:00 AM - 11:00 AM</option>
</select>
</label>
</div>
</section>
<section class="md:col-span-2">
<h2 class="text-[#1b0e0e] text-xl font-bold leading-tight tracking-[-0.015em] mb-4">2. Contact Information</h2>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
<label class="flex flex-col">
<span class="text-sm font-medium text-[#1b0e0e] mb-1">Full Name</span>
<input id="full-name" class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-[#1b0e0e] focus:outline-0 focus:ring-2 focus:ring-[#e92933] border border-[#e7d0d1] bg-white focus:border-[#e92933] h-12 placeholder:text-[#994d51] px-3 py-2.5 text-base font-normal leading-normal" placeholder="Enter your full name" type="text"/>
</label>
<label class="flex flex-col">
<span class="text-sm font-medium text-[#1b0e0e] mb-1">Email Address</span>
<input id="email" class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-[#1b0e0e] focus:outline-0 focus:ring-2 focus:ring-[#e92933] border border-[#e7d0d1] bg-white focus:border-[#e92933] h-12 placeholder:text-[#994d51] px-3 py-2.5 text-base font-normal leading-normal" placeholder="Enter your email" type="email"/>
</label>
<label class="flex flex-col sm:col-span-2">
<span class="text-sm font-medium text-[#1b0e0e] mb-1">Phone Number</span>
<input id="phone" class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-[#1b0e0e] focus:outline-0 focus:ring-2 focus:ring-[#e92933] border border-[#e7d0d1] bg-white focus:border-[#e92933] h-12 placeholder:text-[#994d51] px-3 py-2.5 text-base font-normal leading-normal" placeholder="Enter your phone number" type="tel"/>
</label>
</div>
</section>
<section>
<h2 class="text-[#1b0e0e] text-xl font-bold leading-tight tracking-[-0.015em] mb-4">3. Delivery Method</h2>
<div class="flex flex-col gap-3">
<label class="flex items-center gap-4 rounded-lg border border-solid border-[#e7d0d1] p-4 cursor-pointer hover:border-[#e92933] transition-colors has-[:checked]:border-[#e92933] has-[:checked]:bg-[#fdf2f2]">
<input checked="" class="h-5 w-5 border-2 border-[#e7d0d1] bg-transparent text-transparent checked:border-[#e92933] checked:bg-[image:--radio-dot-svg] focus:outline-none focus:ring-0 focus:ring-offset-0 checked:focus:border-[#e92933]" name="delivery_method" type="radio" value="pickup"/>
<div class="flex grow flex-col">
<p class="text-[#1b0e0e] text-sm font-medium leading-normal">Pickup</p>
<p class="text-xs text-gray-500">Collect your order from our store.</p>
</div>
</label>
</div>
</section>
<section>
<h2 class="text-[#1b0e0e] text-xl font-bold leading-tight tracking-[-0.015em] mb-4">4. Payment Method</h2>
<div class="flex flex-col gap-3">
<label class="flex items-center gap-4 rounded-lg border border-solid border-[#e7d0d1] p-4 cursor-pointer hover:border-[#e92933] transition-colors has-[:checked]:border-[#e92933] has-[:checked]:bg-[#fdf2f2]">
<input class="h-5 w-5 border-2 border-[#e7d0d1] bg-transparent text-transparent checked:border-[#e92933] checked:bg-[image:--radio-dot-svg] focus:outline-none focus:ring-0 focus:ring-offset-0 checked:focus:border-[#e92933]" name="payment_method" type="radio" value="cod"/>
<div class="flex grow flex-col">
<p class="text-[#1b0e0e] text-sm font-medium leading-normal">Pay on shop</p>
</div>
</label>
</div>
</section>
</div>
<div class="flex flex-col items-center px-4 py-6 mt-8 border-t border-[#e7d0d1]">
<button id="order-now-btn" class="flex min-w-[84px] w-full max-w-md cursor-pointer items-center justify-center overflow-hidden rounded-lg h-12 px-5 bg-[#e92933] text-[#fcf8f8] text-base font-bold leading-normal tracking-[0.015em] hover:bg-[#c81e27] transition-colors mb-4">
<span class="truncate">Order Now</span>
</button>
<button id="whatsapp-order-btn" class="flex min-w-[84px] w-full max-w-md cursor-pointer items-center justify-center overflow-hidden rounded-lg h-12 px-5 bg-[#25D366] text-white text-base font-bold leading-normal tracking-[0.015em] hover:bg-[#128C7E] transition-colors">
<span class="truncate">Order through WhatsApp</span>
</button>
</div>
</div>
</main>
</div>
</div>
<?php include "footer.php";?>

<script>
  
// In your checkout.php file, update the cart calculation code:
const cart = JSON.parse(localStorage.getItem('cart')) || [];
const cartSummary = document.getElementById('cart-summary');
let total = 0;

cartSummary.innerHTML = ''; // Clear previous content

if (cart.length === 0) {
  cartSummary.innerHTML = '<p>Your cart is empty</p>';
} else {
  cart.forEach(item => {
    // Convert weight from grams to kg and calculate price
    const weightInKg = parseFloat(item.weight) / 1000;
    const itemTotal = parseFloat(item.price) * weightInKg;
    
    const line = document.createElement('p');
    line.textContent = `${item.name} - ₹${item.price}/kg - ${item.weight}g = ₹${itemTotal.toFixed(2)}`;
    cartSummary.appendChild(line);
    total += itemTotal;
  });

  const totalLine = document.createElement('p');
  totalLine.className = "font-bold mt-2";
  totalLine.textContent = `Total: ₹${total.toFixed(2)}`;
  cartSummary.appendChild(totalLine);
}
document.getElementById('order-now-btn').addEventListener('click', function() {
    const name = document.getElementById('full-name').value;
    const email = document.getElementById('email').value;
    const phone = document.getElementById('phone').value;
    const pickupSlot = document.getElementById('pickup-slot').value;
    const cart = JSON.parse(localStorage.getItem('cart')) || [];

    if (!name || !phone || !pickupSlot || cart.length === 0) {
        alert("Please fill all required fields and make sure your cart isn't empty.");
        return;
    }

    // Calculate total properly
    let total = 0;
    cart.forEach(item => {
        const weightInKg = parseFloat(item.weight) / 1000;
        total += parseFloat(item.price) * weightInKg;
    });

    const formData = new FormData();
    formData.append("name", name);
    formData.append("email", email);
    formData.append("phone", phone);
    formData.append("pickup_slot", pickupSlot);
    formData.append("cart", JSON.stringify(cart));
    formData.append("total", total.toFixed(2));

    fetch("submit-order.php", {
        method: "POST",
        body: formData,
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            localStorage.removeItem("cart");
            window.location.href = "thank_you.php";
        } else {
            alert("Error: " + data.message);
        }
    })
    .catch(err => {
        console.error(err);
        alert("Something went wrong. Please try again.");
    });
});

  // Handle WhatsApp Order
  document.getElementById('whatsapp-order-btn').addEventListener('click', function() {
    const name = document.getElementById('full-name').value;
    const phone = document.getElementById('phone').value;
    const pickupSlot = document.getElementById('pickup-slot').value;

    if (!name || !phone || !pickupSlot || cart.length === 0) {
      return alert("Please fill all required fields and make sure your cart isn't empty.");
    }

    let message = `*New Order from Fresh Cuts*\n\n`;
    message += `*Customer Details:*\n`;
    message += `Name: ${name}\n`;
    message += `Phone: ${phone}\n`;
    message += `Pickup Time: ${pickupSlot}\n\n`;
    message += `*Order Details:*\n`;
    
    cart.forEach(item => {
      const itemTotal = (item.price * (item.weight / 1000));
      message += `- ${item.name} (${item.weight}g): ₹${itemTotal.toFixed(2)}\n`;
    });
    
    message += `\n*Total: ₹${total.toFixed(2)}*`;

    const whatsappURL = `https://wa.me/918208929058?text=${encodeURIComponent(message)}`;
    window.open(whatsappURL, '_blank');
  });
</script>
</body>
</html>