<header class="flex items-center justify-between whitespace-nowrap border-b border-solid border-b-[#f3e7e8] px-6 sm:px-10 py-4 shadow-sm">
  <div class="flex items-center gap-6 sm:gap-8">
    <a class="flex items-center gap-3 text-[#1b0e0e] hover:text-[#e92933] transition-colors" href="home.php">
<div class="size-10 text-[#e92933]">
  <img src="images/image-removebg-preview.png" alt="icon" class="w-full h-full object-contain" />
</div>
 <h1 class="text-xl sm:text-2xl font-bold leading-tight tracking-tight">Super Mutton</h1>
    </a>
    <nav class="hidden sm:flex items-center gap-6">
      <a class="text-[#432c2d] hover:text-[#e92933] text-sm font-medium leading-normal transition-colors" href="Mainmenu.php">Menu</a>
      <a class="text-[#432c2d] hover:text-[#e92933] text-sm font-medium leading-normal transition-colors" href="home.php#recipes">Recipes</a>
      <a class="text-[#432c2d] hover:text-[#e92933] text-sm font-medium leading-normal transition-colors" href="#">About Us</a>
      <a class="text-[#432c2d] hover:text-[#e92933] text-sm font-medium leading-normal transition-colors" href="contact.php">Contact</a>
    </nav>
  </div>
  <div class="flex flex-1 justify-end items-center gap-4 sm:gap-6">
   <form action="search.php" method="GET" class="flex flex-col min-w-32 !h-10 max-w-xs">
  <div class="flex w-full flex-1 items-stretch rounded-full h-full">
    <div class="text-[#994d51] flex border-none bg-[#f8f3f3] items-center justify-center pl-4 rounded-l-full border-r-0">
      <svg fill="currentColor" height="20px" viewBox="0 0 256 256" width="20px" xmlns="http://www.w3.org/2000/svg">
        <path d="M229.66,218.34l-50.07-50.06a88.11,88.11,0,1,0-11.31,11.31l50.06,50.07a8,8,0,0,0,11.32-11.32ZM40,112a72,72,0,1,1,72,72A72.08,72.08,0,0,1,40,112Z"></path>
      </svg>
    </div>
    <input name="query" type="text" class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-full text-[#1b0e0e] focus:outline-0 focus:ring-2 focus:ring-[#e92933]/50 border-none bg-[#f8f3f3] focus:border-none h-full placeholder:text-[#994d51] px-4 rounded-l-none border-l-0 pl-2 text-sm font-normal leading-normal"
      placeholder="Search Mutton..." required />
  </div>
</form>


    <!-- Cart Button with Icon + Badge -->
<div class="relative">
  <button onclick="toggleCart(true)" class="ml-2 text-sm text-blue-600 underline">

  <a class="flex items-center gap-2 min-w-[84px] h-10 px-4 rounded-full bg-[#f8f3f3] hover:bg-[#f3e7e8] text-[#432c2d] hover:text-[#1b0e0e] text-sm font-bold transition-colors">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#e92933]" viewBox="0 0 24 24" fill="currentColor">
      <path d="M7 4h-2l-3 9v2h2a5 5 0 1 0 10 0h4a5 5 0 1 0 10 0h2v-2l-3-9h-2l-1 3H8L7 4zm0 6h13.1l1.3 4H6.1L7 10zm3 9a3 3 0 1 1-6 0 3 3 0 0 1 6 0zm10 0a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
    </svg>
    <span>Cart</span>
    
    <!-- Badge -->
    <span id="cart-count" class="absolute -top-1 -right-1 bg-[#e92933] text-white text-[10px] font-bold rounded-full w-5 h-5 flex items-center justify-center z-10">
      0
    </span>
  </a>
  </button>
</div>


    <!-- User Icon -->
     <a href="admin-login.php">
    <button class="flex max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-full h-10 bg-[#f8f3f3] hover:bg-[#f3e7e8] text-[#432c2d] hover:text-[#1b0e0e] gap-2 text-sm font-bold leading-normal tracking-[0.015em] min-w-0 px-2.5 transition-colors">
      <div class="text-[#1b0e0e]">
        <svg fill="currentColor" height="20px" viewBox="0 0 256 256" width="20px" xmlns="http://www.w3.org/2000/svg">
          <path d="M230.92,212c-15.23-26.33-38.7-45.21-66.09-54.16a72,72,0,1,0-73.66,0C63.78,166.78,40.31,185.66,25.08,212a8,8,0,1,0,13.85,8c18.84-32.56,52.14-52,89.07-52s70.23,19.44,89.07,52a8,8,0,1,0,13.85-8ZM72,96a56,56,0,1,1,56,56A56.06,56.06,0,0,1,72,96Z"></path>
        </svg>
      </div>
    </button>
    </a>
    </div>
  </div>
</header>
