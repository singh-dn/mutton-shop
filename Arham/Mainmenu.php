<?php
?>
<html>
  <head>
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin="" />
    <link
      rel="stylesheet"
      as="style"
      onload="this.rel='stylesheet'"
      href="https://fonts.googleapis.com/css2?display=swap&amp;family=Noto+Sans%3Awght%40400%3B500%3B700%3B900&amp;family=Plus+Jakarta+Sans%3Awght%40400%3B500%3B700%3B800"
    />

    <title>Stitch Design</title>
    <link rel="icon" type="image/x-icon" href="data:image/x-icon;base64," />

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <style>
        html {
    scroll-behavior: smooth;
    scroll-padding-top: 100px; /* Adjust based on your header height */
  }

  body {
  opacity: 0;
  animation: fadeInPage 1s ease-in forwards;
}

@keyframes fadeInPage {
  to {
    opacity: 1;
  }
}
    </style>
  </head>
  <body>
    <div class="relative flex size-full min-h-screen flex-col bg-white group/design-root overflow-x-hidden" style='font-family: "Plus Jakarta Sans", "Noto Sans", sans-serif;'>
      <div class="layout-container flex h-full grow flex-col">
        <header class="flex items-center justify-between whitespace-nowrap border-b border-solid border-b-[#f4f0f0] px-10 py-3">
          <div class="flex items-center gap-4 text-[#181111]">
      <div class="size-10 text-[#e92933]">
  <img src="images/image-removebg-preview.png" alt="icon" class="w-full h-full object-contain" />
</div>
            <h2 class="text-[#181111] text-lg font-bold leading-tight tracking-[-0.015em]">Super Mutton</h2>
          </div>
          <div class="flex flex-1 justify-end gap-8">
            <div class="flex items-center gap-9">
              <a class="text-[#181111] text-sm font-medium leading-normal" href="home.php">Home</a>
              <a class="text-[#181111] text-sm font-medium leading-normal" href="contact.html">Contact</a>
            </div>
<a
  href="menu.php"
  class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-[#e92932] text-white text-sm font-bold leading-normal tracking-[0.015em] transition-all duration-300 hover:bg-[#c21f28] hover:shadow-lg"
>
  Shop Now
</a>

          </div>
        </header>
        <div class="px-40 flex flex-1 justify-center py-5">
          <div class="layout-content-container flex flex-col max-w-[960px] flex-1">
            <div class="flex flex-wrap justify-between gap-3 p-4">
              <div class="flex min-w-72 flex-col gap-3">
                <p class="text-[#181111] tracking-light text-[32px] font-bold leading-tight">Our Menu</p>
                <p class="text-[#886364] text-sm font-normal leading-normal">Explore our selection of fresh, high-quality mutton products A Feast of Flavours, Straight from the Butcher's Block</p>
              </div>
            </div>
            <h3 class="text-[#181111] text-lg font-bold leading-tight tracking-[-0.015em] px-4 pb-2 pt-4">Every Cut, A Culinary Experience.</h3>
            <div class="grid grid-cols-[repeat(auto-fit,minmax(158px,1fr))] gap-3 p-4">
              <div class="flex flex-col gap-3 pb-3">
                <div
                  class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg"
                  style="background-image: url('images/kheema.jpg');"></div>
                <div>
                  <p class="text-[#181111] text-base font-medium leading-normal">मटन खिमा (Mutton Kheema)</p>
                  <p class="text-[#886364] text-sm font-normal leading-normal">Perfect for roasting</p>
                </div>
              </div>
              <div class="flex flex-col gap-3 pb-3">
                <div
                  class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg"
                  style="background-image: url('images/chaap.jpg');"></div>
                <div>
                  <p class="text-[#181111] text-base font-medium leading-normal">मटन चाप (Mutton Chaap)</p>
                  <p class="text-[#886364] text-sm font-normal leading-normal">Ideal for slow cooking</p>
                </div>
              </div>
              <div class="flex flex-col gap-3 pb-3">
                <div
                  class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg"
                  style="background-image: url('images/kaleji.jpg');"></div>
                <div>
                  <p class="text-[#181111] text-base font-medium leading-normal">कलेजी प्युअर (Kaleji Pure)</p>
                  <p class="text-[#886364] text-sm font-normal leading-normal">Tender and flavorful</p>
                </div>
              </div>
              <div class="flex flex-col gap-3 pb-3">
                <div
                  class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg"
                  style="background-image: url('images/mundi-bharili.jpg');"></div>
                <div>
                  <p class="text-[#181111] text-base font-medium leading-normal">मुंडी भरीली (Mundi Bharili)</p>
                  <p class="text-[#886364] text-sm font-normal leading-normal">Elegant and succulent</p>
                </div>
              </div>
            </div>
            <h3 class="text-[#181111] text-lg font-bold leading-tight tracking-[-0.015em] px-4 pb-2 pt-4">From Farm to Flame – Taste the Difference.</h3>
            <div class="grid grid-cols-[repeat(auto-fit,minmax(158px,1fr))] gap-3 p-4">
              <div class="flex flex-col gap-3 pb-3">
                <div
                  class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg"
                  style="background-image: url('images/mutton.jpg');"></div>
                <div>
                  <p class="text-[#181111] text-base font-medium leading-normal">मटन (Mutton)</p>
                  <p class="text-[#886364] text-sm font-normal leading-normal">Versatile for various dishes</p>
                </div>
              </div>
              <div class="flex flex-col gap-3 pb-3">
                <div
                  class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg"
                  style="background-image: url('images/mutton-leg.jpg');"></div>
                <div>
                  <p class="text-[#181111] text-base font-medium leading-normal">मटन लेग (Mutton Leg)</p>
                  <p class="text-[#886364] text-sm font-normal leading-normal">Ready-to-cook with spices</p>
                </div>
              </div>
            </div>
            <h3 class="text-[#181111] text-lg font-bold leading-tight tracking-[-0.015em] px-4 pb-2 pt-4">Rich Cuts. Bold Flavors. Only the Best.</h3>
            <div class="grid grid-cols-[repeat(auto-fit,minmax(158px,1fr))] gap-3 p-4">
              <div class="flex flex-col gap-3 pb-3">
                <div
                  class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg"
                  style="background-image: url('images/mundi-khali.jpg');"></div>
                <div>
                  <p class="text-[#181111] text-base font-medium leading-normal">मुंडी खाली (Mundi Khali)</p>
                  <p class="text-[#886364] text-sm font-normal leading-normal">Savory and seasoned</p>
                </div>
              </div>
              <div class="flex flex-col gap-3 pb-3">
                <div
                  class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg"
                  style="background-image: url('images/paya-bhujava.jpg');"></div>
                <div>
                  <p class="text-[#181111] text-base font-medium leading-normal">पाय भुजाव (Paya Bhujava)</p>
                  <p class="text-[#886364] text-sm font-normal leading-normal">Juicy and flavorful</p>
                </div>
              </div>
              <div class="flex flex-col gap-3 pb-3">
                <div
                  class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg"
                  style="background-image: url('images/vandi-mix.jpg');"></div>
                <div>
                  <p class="text-[#181111] text-base font-medium leading-normal">वंडी मिक्स (Vandi Mix)</p>
                  <p class="text-[#886364] text-sm font-normal leading-normal">Marinated and ready to grill</p>
                </div>
              </div>
            </div>
            <h3 class="text-[#181111] text-lg font-bold leading-tight tracking-[-0.015em] px-4 pb-2 pt-4">Where Every Dish Starts with Premium Meat.</h3>
            <div class="grid grid-cols-[repeat(auto-fit,minmax(158px,1fr))] gap-3 p-4">
              <div class="flex flex-col gap-3 pb-3">
                <div
                  class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg"
                  style="background-image: url('images/vandi-pure.jpg');"></div>
                <div>
                  <p class="text-[#181111] text-base font-medium leading-normal">वंडी प्युअर (Vandi Pure)</p>
                  <p class="text-[#886364] text-sm font-normal leading-normal">Rich in flavor</p>
                </div>
              </div>
              <div class="flex flex-col gap-3 pb-3">
                <div
                  class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg"
                  style="background-image: url('images/kesar.jpg');"></div>
                <div>
                  <p class="text-[#181111] text-base font-medium leading-normal">केसर (Kesar)</p>
                  <p class="text-[#886364] text-sm font-normal leading-normal">Distinctive taste</p>
                </div>
              </div>
              <div class="flex flex-col gap-3 pb-3">
                <div
                  class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg"
                  style="background-image: url('images/kofees.jpg');"></div>
                <div>
                  <p class="text-[#181111] text-base font-medium leading-normal">कोफीस (Kofees)</p>
                  <p class="text-[#886364] text-sm font-normal leading-normal">Nutrient-dense</p>
                </div>
              </div>
            </div>
                       <h3 class="text-[#181111] text-lg font-bold leading-tight tracking-[-0.015em] px-4 pb-2 pt-4">Premium Mutton Cuts</h3>
            <div class="grid grid-cols-[repeat(auto-fit,minmax(158px,1fr))] gap-3 p-4">
              <div class="flex flex-col gap-3 pb-3">
                <div
                  class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg"
                  style="background-image: url('images/paya.jpg');"></div>
                <div>
                  <p class="text-[#181111] text-base font-medium leading-normal">पाय (Paya)</p>
                  <p class="text-[#886364] text-sm font-normal leading-normal">Perfect for roasting</p>
                </div>
              </div>
              <div class="flex flex-col gap-3 pb-3">
                <div
                  class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg"
                  style="background-image: url('images/khadan.jpg');" ></div>
                <div>
                  <p class="text-[#181111] text-base font-medium leading-normal">खाडन (Khadan)</p>
                  <p class="text-[#886364] text-sm font-normal leading-normal">Ideal for slow cooking</p>
                </div>
              </div>
              <div class="flex flex-col gap-3 pb-3">
                <div
                  class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg"
                  style="background-image: url('images/bheja.jpg');"></div>
                <div>
                  <p class="text-[#181111] text-base font-medium leading-normal">भेजा (Bheja)</p>
                  <p class="text-[#886364] text-sm font-normal leading-normal">Tender and flavorful</p>
                </div>
              </div>
              <div class="flex flex-col gap-3 pb-3">
                <div
                  class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg"
                  style="background-image: url('images/mundi-bhujava-khali.jpg');"></div>
                <div>
                  <p class="text-[#181111] text-base font-medium leading-normal">मुंडी भुजाव (खाली) (Mundi Bhujava Khali)</p>
                  <p class="text-[#886364] text-sm font-normal leading-normal">Elegant and succulent</p>
                </div>
              </div>
              
            </div>
          </div>
         
        </div>
         <?php include 'footer.php'; ?>
        
  </body>
</html>
