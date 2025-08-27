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
    <link rel="stylesheet" href="style.css">



  </head>
  <body class="bg-[#fdfbfb]">
<div class="relative flex size-full min-h-screen flex-col group/design-root overflow-x-hidden" style='font-family: "Plus Jakarta Sans", "Noto Sans", sans-serif;'>
<div class="layout-container flex h-full grow flex-col">
<?php include "header.php"; ?>
        <div class="px-40 flex flex-1 justify-center py-5">
          <div class="layout-content-container flex flex-col max-w-[960px] flex-1">
            <div class="flex flex-wrap gap-2 p-4">
              <a class="text-[#886364] text-base font-medium leading-normal" href="/Meat/Arham/home.html">Home</a>
              <span class="text-[#886364] text-base font-medium leading-normal">/</span>
              <span class="text-[#181111] text-base font-medium leading-normal">Contact</span>
            </div>
            <h2 class="text-[#181111] tracking-light text-[28px] font-bold leading-tight px-4 text-left pb-3 pt-5">Find Us</h2>
           <p class="text-[#181111] text-base font-normal leading-normal pb-3 pt-1 px-4">
  We're located in kalyan (west) click on map to get the location.
</p>

<div class="text-[#181111] text-base font-normal leading-normal px-4 pb-6 space-y-3">
  <p><strong>📍 Address:</strong> Super Mutton Shop, Near Birla College, kalyan-421103</p>
  <p><strong>📞 Call us at:</strong> <a href="tel:9975777662" class="text-[#e92932] hover:underline font-medium">9975777662</a></p>
  <p><strong>📧 Email us:</strong> <a href="mailto:supermutton@gmail.com" class="text-[#e92932] hover:underline font-medium">supermutton@gmail.com</a></p>
  <p class="text-sm text-[#886364] pt-2">Have a question or want to pre-order? We’re just a call or email away!</p>
</div>

  <div class="map" data-aos="fade-up">
    <iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3766.842218413113!2d73.147596!3d19.245707!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMTnCsDE0JzQ0LjYiTiA3M8KwMDgnNTEuNCJF!5e0!3m2!1sen!2sin!4v1744579571623!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div>
  </div>
  </div>
<?php include "footer.php"; ?>
      </div>
    </div>
  </body>
</html>
