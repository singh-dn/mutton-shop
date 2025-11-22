<?php
?>
<html>

<head>
  <link crossorigin="" href="https://fonts.gstatic.com/" rel="preconnect" />
  <link as="style"
    href="https://fonts.googleapis.com/css2?display=swap&amp;family=Noto+Sans%3Awght%40400%3B500%3B700%3B900&amp;family=Plus+Jakarta+Sans%3Awght%40400%3B500%3B700%3B800"
    onload="this.rel='stylesheet'" rel="stylesheet" />
  <meta charset="utf-8" />
  <title>Super Mutton Shop</title>
  <link rel="stylesheet" href="style.css">
  <link href="data:image/x-icon;base64," rel="icon" type="image/x-icon" />
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap');
  </style>
</head>

<body class="bg-[#f7f7f7]" style="animation: fadeInPage 1s ease-in forwards;">
  <div class="relative flex size-full min-h-screen flex-col group/design-root overflow-x-hidden"
    style='font-family: "Plus Jakarta Sans", "Noto Sans", sans-serif;'>
    <div class="layout-container flex h-full grow flex-col">
      <?php include 'header.php'; ?>
      <main class="px-4 sm:px-10 md:px-20 lg:px-40 flex flex-1 justify-center py-8 sm:py-12">
        <div class="layout-content-container flex flex-col max-w-screen-xl w-full flex-1">
          <section class="@container">
            <div class="@[480px]:p-4">
              <div
                class="relative flex min-h-[400px] sm:min-h-[480px] flex-col gap-6 bg-cover bg-center bg-no-repeat @[480px]:gap-8 @[480px]:rounded-xl items-center justify-center p-6 sm:p-8 text-center shadow-lg hero-gradient overflow-hidden">

                <!-- Animated Spotlight SVG Background -->
                <div
                  class="absolute inset-0 z-0 pointer-events-none animate-pulse-slow scale-[1.4] sm:scale-[1.1] transition-transform duration-1000 ease-in-out">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 3787 2842" fill="none" class="w-full h-full">
                    <g filter="url(#filter)">
                      <ellipse cx="1924.71" cy="273.501" rx="1924.71" ry="273.501"
                        transform="matrix(-0.822377 -0.568943 -0.568943 0.822377 3631.88 2291.09)" fill="white"
                        fill-opacity="0.18" />
                    </g>
                    <defs>
                      <filter id="filter" x="0.860352" y="0.838989" width="3785.16" height="2840.26"
                        filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                        <feFlood flood-opacity="0" result="BackgroundImageFix" />
                        <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape" />
                        <feGaussianBlur stdDeviation="151" result="effect1_foregroundBlur_1065_8" />
                      </filter>
                    </defs>
                  </svg>
                </div>

                <!-- Hero Text -->
                <div class="flex flex-col gap-3 sm:gap-4 relative z-10 text-center">
                  <h1 class="text-white text-4xl md:text-7xl tracking-tight max-w-3xl mx-auto leading-tight font-bold"
                    style="font-family: 'Playfair Display', serif;">
                    <span class="inline-block drop-shadow-lg">
                      Where Taste Meets Tradition!
                    </span>
                  </h1>
                  <p class="text-white text-lg md:text-2xl mt-2 font-light tracking-wide">
                    Fresh. Tender. Unmatched Quality — Only at Super Mutton Shop.
                  </p>
                </div>


                <!-- Button -->
                <button
                  class="flex min-w-[120px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-full h-10 px-6 @[480px]:h-12 @[480px]:px-8 bg-[#e92933] hover:bg-red-700 text-white text-sm sm:text-base font-bold leading-normal tracking-[0.015em] transition-colors shadow-md hover:shadow-lg relative z-10">
                  <a class="truncate" href="Mainmenu.php">Explore Menu</a>
                </button>
              </div>
            </div>
          </section>

          <section class="py-8 sm:py-12">
            <h2
              class="text-[#1b0e0e] text-2xl sm:text-3xl font-bold leading-tight tracking-[-0.015em] px-4 pb-4 sm:pb-6 text-center sm:text-left">
              Shop by Category</h2>
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 p-4">
              <a class="category-card flex flex-col gap-3 pb-3 group transition-all duration-300 ease-in-out transform hover:-translate-y-1"
                href="menu.php">
                <div class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg overflow-hidden shadow-md">
                  <div
                    class="category-image w-full h-full bg-cover bg-center transition-transform duration-300 ease-in-out"
                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAJp8be_CaNvlGSA5K8n5KyBYXnB0FcFLoFpT5iah_I5pX4aZNRhwI1GM68NuoY8QPRCIcsb-YzL0tA9XqKbI0TZ581hCjSdp25LuGmngyIb-uVRRe8VqRpstw2rWTfeS8lp1ScIsRg3QQLmvPPwlEKiiuzLA-29TV5CQkcZ9j7lcOTOncppt74VH11JDsRyYFToQRDQ3061rPHvC2o0DWI9UJsQhXt-Z1LIWS5S1CvGA5QgEwIQG3Vhmz0xe0AgydiSTAyxdE2XG8");'>
                  </div>
                </div>
                <p
                  class="category-name text-[#432c2d] text-base sm:text-lg font-semibold leading-normal text-center transition-colors duration-300 ease-in-out">
                  All Mutton Items</p>
              </a>
              <a class="category-card flex flex-col gap-3 pb-3 group transition-all duration-300 ease-in-out transform hover:-translate-y-1"
                href="bone-in.php">
                <div class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg overflow-hidden shadow-md">
                  <div
                    class="category-image w-full h-full bg-cover bg-center transition-transform duration-300 ease-in-out"
                    style='background-image: url("https://todayfoods.in/wp-content/uploads/2023/08/Soup-Bone-Mutton.jpg");'>
                  </div>
                </div>
                <p
                  class="category-name text-[#432c2d] text-base sm:text-lg font-semibold leading-normal text-center transition-colors duration-300 ease-in-out">
                  Bone-in Items</p>
              </a>
              <a class="category-card flex flex-col gap-3 pb-3 group transition-all duration-300 ease-in-out transform hover:-translate-y-1"
                href="boneless.php">
                <div class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg overflow-hidden shadow-md">
                  <div
                    class="category-image w-full h-full bg-cover bg-center transition-transform duration-300 ease-in-out"
                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAMd6WkGeYaeHIoCN7-3W3mOY7jBjYUzHapINfWXfdnumwxI4KJBpg5bV1GS9HGITfLiL0IMKoatEU49auWiI2ftqDYGgX3DACkKIZ69T95cd8Wb3MPtFugHCIp4vRbMoF7PisI6l5349VW7r3v7XkVlRVEufgxUYdbuCtQ9lu9wje4MNwCA0SfHBLiYSjZ9HADj5okEwo2aVUNMVt96O1B63fiQk_xq0o0OKEBBH5x8E-SF81BgY3Je11wRJ9N5sJ4r1GImrUmVb4");'>
                  </div>
                </div>
                <p
                  class="category-name text-[#432c2d] text-base sm:text-lg font-semibold leading-normal text-center transition-colors duration-300 ease-in-out">
                  Organ & Soft Parts</p>
              </a>
              <a class="category-card flex flex-col gap-3 pb-3 group transition-all duration-300 ease-in-out transform hover:-translate-y-1"
                href="misc.php">
                <div class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg overflow-hidden shadow-md">
                  <div
                    class="category-image w-full h-full bg-cover bg-center transition-transform duration-300 ease-in-out"
                    style='background-image: url("https://alifbazaar.com/shop/pub/media/catalog/product/cache/5ace2bab77ec6fd1f966e1a80386602f/0/2/02_7.jpg");'>
                  </div>
                </div>
                <p
                  class="category-name text-[#432c2d] text-base sm:text-lg font-semibold leading-normal text-center transition-colors duration-300 ease-in-out">
                  Extras / mix</p>
              </a>
            </div>
          </section>
          <section class="py-8 sm:py-12 bg-[#f8f3f3] rounded-xl my-8 sm:my-12">
            <h2
              class="text-[#1b0e0e] text-2xl sm:text-3xl font-bold leading-tight tracking-[-0.015em] px-4 pb-4 sm:pb-6 text-center">
              Top Selling Products</h2>
            <div
              class="flex overflow-x-auto [-ms-scrollbar-style:none] [scrollbar-width:none] [&amp;::-webkit-scrollbar]:hidden p-4">
              <div class="flex items-stretch gap-4 sm:gap-6">
                <div
                  class="special-offer-card flex h-full flex-1 flex-col gap-4 rounded-lg min-w-[280px] sm:min-w-80 bg-white p-4 shadow-lg hover:shadow-xl transition-shadow duration-300">
                  <div
                    class="w-full bg-center bg-no-repeat aspect-video bg-cover rounded-lg flex flex-col overflow-hidden">
                    <div
                      class="special-offer-image w-full h-full bg-cover bg-center transition-transform duration-300 ease-in-out"
                      style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCnbnr2Wf_2YzMCXXapF17uBw0ApMHJzsspnbR6TyNc8i7Du1nLTEAtbSHkjWbzjbffr1v0xnvU5_z_149EU4GqefJPmj_H7ebynKHZU5PD5eEx57TcGpLmsr5sCTR9sxEA_wB5HoZfVgam6eRi_KJZ_fk_3N6maOs5oZeFvCROXf8s1znxFFI2c535j_nMrlBdU62aHBUYvrLe_3-Wq_LAHzPD-5E9teRvuocoEEmjJtOlCobjIfRsANaalB5M_YSVqOecaubwAGI");'>
                    </div>
                  </div>
                  <div>
                    <p class="text-[#1b0e0e] text-base sm:text-lg font-semibold leading-normal mb-1">मटन (Regular
                      Mutton)</p>
                    <p class="text-[#994d51] text-sm font-normal leading-normal">“Pure Mutton. Pure Joy.”
                      Every bite is a celebration of flavor.</p>
                  </div>
                </div>
                <div
                  class="special-offer-card flex h-full flex-1 flex-col gap-4 rounded-lg min-w-[280px] sm:min-w-80 bg-white p-4 shadow-lg hover:shadow-xl transition-shadow duration-300">
                  <div
                    class="w-full bg-center bg-no-repeat aspect-video bg-cover rounded-lg flex flex-col overflow-hidden">
                    <div
                      class="special-offer-image w-full h-full bg-cover bg-center transition-transform duration-300 ease-in-out"
                      style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCSJTRP9w-oVt1cp4YVIJ_r57JE1XVtYcced491y2NN-sYC2tt5OYexOqtp0YaVIOEBiVacQRJXlqq3XL1eB4nzFJD7zxjCsHD1Fx3fApkgUZXkiPJv1GSKzKQ4ovWkdPl93qrfO4AgGQc1cEtrXPxy7g7Ozn1mg_tYL5xgkaAMfvTHUIq_BPI_HE65PNPIyjuGOyYV6Zle1a1GJv8JtXQW2mC9U9HvwfnoCxPguKVY_fik6bsQrNdrlNviVh2tGRYjEQLHodwrq88");'>
                    </div>
                  </div>
                  <div>
                    <p class="text-[#1b0e0e] text-base sm:text-lg font-semibold leading-normal mb-1">मटन लेग (Leg)</p>
                    <p class="text-[#994d51] text-sm font-normal leading-normal">“The Royal Raan – Fit for a Feast”
                      Tender, juicy, and truly majestic..</p>
                  </div>
                </div>
                <div
                  class="special-offer-card flex h-full flex-1 flex-col gap-4 rounded-lg min-w-[280px] sm:min-w-80 bg-white p-4 shadow-lg hover:shadow-xl transition-shadow duration-300">
                  <div
                    class="w-full bg-center bg-no-repeat aspect-video bg-cover rounded-lg flex flex-col overflow-hidden">
                    <div
                      class="special-offer-image w-full h-full bg-cover bg-center transition-transform duration-300 ease-in-out"
                      style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCjWKbdveVzUYBYeNdrKJcXFQAE0svVsM9nUUlfYdjglVbDPB3PFJd7d9CSgwVU6wXP-MEb5Niegjvpgn55OVTx3U0ZZjK_ZCwYzo3O7b9RfmxfcKHtBsBt37f9ZcKduCAvEreSFybapIAV0oBT7iQP4ihcAPnwP8Y9jwJ6Ou4C3imLNrn93U-8w-FwKy1egWmQt4yyLSQl7XTuZHGFr8B8h3qzC79O9TNUx2y1GKI1JLGwTJwoh0GH0jSZT1tj7wGhPVLfokehI1k");'>
                    </div>
                  </div>
                  <div>
                    <p class="text-[#1b0e0e] text-base sm:text-lg font-semibold leading-normal mb-1">भेळा (Brain)</p>
                    <p class="text-[#994d51] text-sm font-normal leading-normal">“Soft, Savory & Supreme – That’s Our
                      Bheja”
                      A delicacy done right.</p>
                  </div>

                </div>
              </div>

            </div>
            <div class="flex justify-center">
              <button
                class="flex min-w-[120px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-full h-10 px-6 @[480px]:h-12 @[480px]:px-8 bg-[#e92933] hover:bg-red-700 text-white text-sm sm:text-base font-bold leading-normal tracking-[0.015em] transition-colors shadow-md hover:shadow-lg relative z-10">
                <a class="truncate" href="menu.php">Order Now</a>
              </button>
            </div>

          </section>
          <h2
            class="text-[#1b0e0e] text-2xl sm:text-3xl font-bold leading-tight tracking-[-0.015em] px-4 pb-4 sm:pb-6 text-center">
            Gallary</h2>
          <div class="container">
            <div class="card-grid" id="cardGrid"></div>
          </div>

          <script src="script.js"></script>
          <section id="recipes" class="py-8 sm:py-12" aria-labelledby="recipes-heading">
            <h2
              class="text-[#1b0e0e] text-2xl sm:text-3xl font-bold leading-tight tracking-[-0.015em] px-4 pb-4 sm:pb-6 text-center sm:text-left">
              Delicious Recipes</h2>
            <div
              class="flex overflow-x-auto [-ms-scrollbar-style:none] [scrollbar-width:none] [&amp;::-webkit-scrollbar]:hidden p-4">
              <div class="flex items-stretch gap-4 sm:gap-6">
                <a class="recipe-card flex h-full flex-1 flex-col gap-4 rounded-lg min-w-[280px] sm:min-w-80 bg-white p-4 shadow-lg hover:shadow-xl transition-all duration-300 ease-in-out transform hover:-translate-y-1"
                  href="mutton_curry.php">
                  <div
                    class="w-full bg-center bg-no-repeat aspect-video bg-cover rounded-lg flex flex-col overflow-hidden">
                    <div
                      class="recipe-image w-full h-full bg-cover bg-center transition-transform duration-300 ease-in-out"

                      style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCPodUVOS-G1AN742JLGaveY9tqB6DFeoPaIhQ6PXNEFWN74yDof2oazxax2mk1Ry_Hk-mJCTTFf2H6Ue3hugQC8zwop7utrs2qRJfWROfgx6MjEWwtIVcBEAPo_7I0Dn3naPd8AckcBllHnccjt_SbZ6pul8TdRFK25fu_WOAaYpuK10BfRsoGq7_JMas4vfSg6mPnF6eca7ON3RrgKd0sOQ1nWnOjXUQMIz_c2152jRvEgRZ6PhfXQDIINZh3bi0wbkaHgmJvZCQ");'>
                    </div>
                  </div>
                  <div>
                    <p
                      class="text-[#1b0e0e] group-hover:text-[#e92933] text-base sm:text-lg font-semibold leading-normal mb-1 transition-colors duration-300">
                      Classic Mutton Curry</p>
                    <p class="text-[#994d51] text-sm font-normal leading-normal">A traditional recipe for a rich and
                      aromatic mutton curry.</p>
                  </div>
                </a>
                <a class="recipe-card flex h-full flex-1 flex-col gap-4 rounded-lg min-w-[280px] sm:min-w-80 bg-white p-4 shadow-lg hover:shadow-xl transition-all duration-300 ease-in-out transform hover:-translate-y-1"
                  href="biryani.html">
                  <div
                    class="w-full bg-center bg-no-repeat aspect-video bg-cover rounded-lg flex flex-col overflow-hidden">
                    <div
                      class="recipe-image w-full h-full bg-cover bg-center transition-transform duration-300 ease-in-out"
                      style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuD-u_iNqoPeBQmBFNNWWcjOlZsNl2VPGpbjtQSGaodcaSGX_MQWC5datcndP1ajWm7T-Qg11m06VyrU2iY9FA9snZ4UWqnIa6OfX3SljSutG1jHzVZ7SqkEeetCY5uyTsCRVkJijJt-Dilw42BLiYwkMn3QzyZTU0FVtLqmGqXgWV2ZY9HFGgqKISrUrJUZYKc2aoskWmTYlaU7Z3c5af5sPgcpT6--8ANVkHUSRnI-jG1ze_gVrPj_Aeb-8dOeSSlvBwb9VglUP20");'>
                    </div>
                  </div>
                  <div>
                    <p
                      class="text-[#1b0e0e] group-hover:text-[#e92933] text-base sm:text-lg font-semibold leading-normal mb-1 transition-colors duration-300">
                      Flavorful Mutton Biryani</p>
                    <p class="text-[#994d51] text-sm font-normal leading-normal">Learn how to make a delicious and
                      authentic mutton biryani.</p>
                  </div>
                </a>
                <a class="recipe-card flex h-full flex-1 flex-col gap-4 rounded-lg min-w-[280px] sm:min-w-80 bg-white p-4 shadow-lg hover:shadow-xl transition-all duration-300 ease-in-out transform hover:-translate-y-1"
                  href="roasted.html">
                  <div
                    class="w-full bg-center bg-no-repeat aspect-video bg-cover rounded-lg flex flex-col overflow-hidden">
                    <div
                      class="recipe-image w-full h-full bg-cover bg-center transition-transform duration-300 ease-in-out"
                      style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCjaqexuLNRCAkvqGnKsC2DhjctNq4zvnZ26ZB1OAaxlLms5H3P1Mhp-pyJbwMxxub5Bi9tmkCSaV5gG2pn93qo1hwq1PnTiXbeoU2G8rPse3eYC8GtBd21rNypN88SqagyhBKmyYpE3Nhj2siNyVzwOwhNBDVD6AMP26lfo5GmJQNzh-MlV1Q3I8vAjLYWeLIQsYwlZVUzfzZpy-PfL1KP0JrB0ua8F7-GfkIE6YuMaLBdo6ZLODM3y8BKPdMlo6fNuNmkHHi0LXw");'>
                    </div>
                  </div>
                  <div>
                    <p
                      class="text-[#1b0e0e] group-hover:text-[#e92933] text-base sm:text-lg font-semibold leading-normal mb-1 transition-colors duration-300">
                      Succulent Mutton Roast</p>
                    <p class="text-[#994d51] text-sm font-normal leading-normal">Perfect for a special occasion. Tender
                      and juicy mutton roast.</p>
                  </div>
                </a>
              </div>
            </div>
          </section>
        </div>
      </main>
      <div class="floating-buttons">
        <a href="tel:+918208929058" data-aos="fade-left" data-aos-delay="500">Call Us</a>
        <ul class="example-2">
          <li class="icon-content" data-aos="fade-left" data-aos-delay="600">
            <a data-social="whatsapp" aria-label="Whatsapp"
              href="https://api.whatsapp.com/send?phone=918208929058&amp;text=Save%20this%20to%20your%20Favorites%20-%20@wilsondesouza">
              <div class="filled"></div>
              <svg xml:space="preserve" viewBox="0 0 24 24" class="bi bi-whatsapp" fill="currentColor" height="24"
                width="24" xmlns="http://www.w3.org/2000/svg">
                <path fill="currentColor"
                  d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335 .157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z">
                </path>
              </svg>
            </a>
            <div class="tooltip">Whatsapp</div>
          </li>

          <li class="icon-content" data-aos="fade-left" data-aos-delay="700">
            <a data-social="instagram" aria-label="Instagram" href="https://www.instagram.com/">
              <div class="filled"></div>
              <svg xml:space="preserve" viewBox="0 0 16 16" class="bi bi-instagram" fill="currentColor" height="16"
                width="16" xmlns="http://www.w3.org/2000/svg">
                <path fill="currentColor"
                  d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.9 3.9 0 0 0-1.417.923A3.9 3.9 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.9 3.9 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.9 3.9 0 0 0-.923-1.417A3.9 3.9 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599s.453.546.598.92c.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.5 2.5 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.5 2.5 0 0 1-.92-.598 2.5 2.5 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233s.008-2.388.046-3.231c.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92s.546-.453.92-.598c.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92m-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217m0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334">
                </path>
              </svg>
            </a>
            <div class="tooltip">Instagram</div>
          </li>
        </ul>
      </div>
      <!-- <footer class="flex justify-center bg-[#1b0e0e] text-white py-10 sm:py-16">
<div class="flex max-w-screen-xl w-full flex-1 flex-col px-6 sm:px-10">
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 mb-8">
<div>
<h3 class="text-lg font-semibold mb-4">Super Mutton Shop</h3>
 <p style="margin: 15px 0;"><strong>Call us at</strong><br><span style="color: #ffffff;">9975777662</span></p>
        <p><strong>Email us</strong><br><span style="color: #ffffff;">supermutton@gmail.com</span></p>
        <a href="https://maps.app.goo.gl/32aaX4fNi2YJW7sb7"><button style="margin-top: 15px; background-color: #ffffff; color: #000; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;" href="https://maps.app.goo.gl/32aaX4fNi2YJW7sb7">Locate Our Store</button></a> 
</div>
<div>
<h3 class="text-lg font-semibold mb-4">Quick Links</h3>
<ul class="space-y-2">
<li><a class="text-gray-400 hover:text-white text-sm transition-colors" href="menu.php">Shop</a></li>
<li><a class="text-gray-400 hover:text-white text-sm transition-colors" href="home.php#recipes">Recipes</a></li>
<li><a class="text-gray-400 hover:text-white text-sm transition-colors" href="#">About Us</a></li>
</ul>
</div>
<div>
<h3 class="text-lg font-semibold mb-4">Customer Service</h3>
<ul class="space-y-2">
<li><a class="text-gray-400 hover:text-white text-sm transition-colors" href="contact.html">Contact</a></li>
<li><a class="text-gray-400 hover:text-white text-sm transition-colors" href="#">Mail Us</a></li>
</ul>
</div>
<div>
<h3 class="text-lg font-semibold mb-4">Connect With Us</h3>
<div class="flex space-x-4">
<a class="text-gray-400 hover:text-white transition-colors" href="facebook.com">
<svg fill="currentColor" height="24px" viewBox="0 0 256 256" width="24px" xmlns="http://www.w3.org/2000/svg"><path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm8,191.63V152h24a8,8,0,0,0,0-16H136V112a16,16,0,0,1,16-16h16a8,8,0,0,0,0-16H152a32,32,0,0,0-32,32v24H96a8,8,0,0,0,0,16h24v63.63a88,88,0,1,1,16,0Z"></path></svg>
</a>
<a class="text-gray-400 hover:text-white transition-colors" href="#">
<svg fill="currentColor" height="24px" viewBox="0 0 256 256" width="24px" xmlns="http://www.w3.org/2000/svg"><path d="M247.39,68.94A8,8,0,0,0,240,64H209.57A48.66,48.66,0,0,0,168.1,40a46.91,46.91,0,0,0-33.75,13.7A47.9,47.9,0,0,0,120,88v6.09C79.74,83.47,46.81,50.72,46.46,50.37a8,8,0,0,0-13.65,4.92c-4.31,47.79,9.57,79.77,22,98.18a110.93,110.93,0,0,0,21.88,24.2c-15.23,17.53-39.21,26.74-39.47,26.84a8,8,0,0,0-3.85,11.93c.75,1.12,3.75,5.05,11.08,8.72C53.51,229.7,65.48,232,80,232c70.67,0,129.72-54.42,135.75-124.44l29.91-29.9A8,8,0,0,0,247.39,68.94Zm-45,29.41a8,8,0,0,0-2.32,5.14C196,166.58,143.28,216,80,216c-10.56,0-18-1.4-23.22-3.08,11.51-6.25,27.56-17,37.88-32.48A8,8,0,0,0,92,169.08c-.47-.27-43.91-26.34-44-96,16,13,45.25,33.17,78.67,38.79A8,8,0,0,0,136,104V88a32,32,0,0,1,9.6-22.92A30.94,30.94,0,0,1,167.9,56c12.66.16,24.49,7.88,29.44,19.21A8,8,0,0,0,204.67,80h16Z"></path></svg>
</a>
<a class="text-gray-400 hover:text-white transition-colors" href="#">
<svg fill="currentColor" height="24px" viewBox="0 0 256 256" width="24px" xmlns="http://www.w3.org/2000/svg"><path d="M128,80a48,48,0,1,0,48,48A48.05,48.05,0,0,0,128,80Zm0,80a32,32,0,1,1,32-32A32,32,0,0,1,128,160ZM176,24H80A56.06,56.06,0,0,0,24,80v96a56.06,56.06,0,0,0,56,56h96a56.06,56.06,0,0,0,56-56V80A56.06,56.06,0,0,0,176,24Zm40,152a40,40,0,0,1-40,40H80a40,40,0,0,1-40-40V80A40,40,0,0,1,80,40h96a40,40,0,0,1,40,40ZM192,76a12,12,0,1,1-12-12A12,12,0,0,1,192,76Z"></path></svg>
</a>
</div>
</div>
</div>
<div class="border-t border-gray-700 pt-8 text-center">
<p class="text-gray-400 text-sm leading-normal">@2025 supermutton shop</p>
</div>
</div>
</footer> -->
      <?php include "footer.php"; ?>
    </div>
  </div>

  <!-- Cart Overlay -->
  <div id="cartOverlay"
    class="fixed inset-0 bg-black bg-opacity-40 backdrop-blur-sm hidden z-40 transition-opacity duration-300"
    onclick="toggleCart(false)"></div>

  <!-- Side Cart Panel with Enhanced Design -->
  <div id="cartPanel"
    class="fixed right-0 top-0 w-full sm:w-[400px] max-w-full h-full bg-white shadow-2xl transform translate-x-full transition-transform duration-500 ease-in-out z-50 flex flex-col">

    <!-- Header -->
    <div class="flex items-center justify-between px-6 py-4 border-b bg-[#e3e3e3]">
      <h2 class="text-xl font-bold text-[#black]">🛒 Your Cart</h2>
      <button onclick="toggleCart(false)"
        class="text-[#e92933] text-3xl font-bold hover:scale-125 transition-transform">&times;</button>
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
      <a href="checkout.php"><button
          class="w-full py-3 rounded-lg bg-[#e92933] text-white font-bold text-center hover:bg-[#c51e2a] transition duration-300">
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