const cards = [
  {
    title: "Freshly Cut Mutton Farm to Table",
    src: "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nqU5-MptN2xlBexTMB_Yf8xfrsM8jpz_XtW3UaLZf9MMzVlCmh2zAVFc-G7q9t0-dLeu923-7xFQCHvvUh12f0Mu0ruR9zzlKKWCctR9_-EXMK-hHghRCa70hyTQUn50gSXdyM=s1360-w1360-h1020-rw",
  },
  {
    title: "Freshness in Every Frame",
    src: "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nrFX93VyXdOoHYXAegv-RcwGtNd_Pj_-eoAvIjbzlpBzeFe5EB_ciGlJIGKh9wFphZteQ0btwZuzhz9sI-x3q2JZed6XXPVuCdiXdu3YqGooNLOLkv9ew-i9vqo64zbJR7d1Gck3w=s1360-w1360-h1020-rw",
  },
  {
    title: "Hygienically Handled with Care",
    src: "https://lh3.googleusercontent.com/gps-cs-s/AC9h4noxCTUdsf2NWexPcxX4wlk6u1HR-16E2q4aaxrZGH8ERsYKBmwHonLkj4Hc92VZgnMSr-8u1-YMTCJIojFePYF0PRASsgNU_a7W92x9P9vHf4TijwbYvvt-lrpCIkNVjMxWGVVN=s1360-w1360-h1020-rw",
  },
  {
    title: "Weekend Special Kheema & More!",
    src: "https://lh3.googleusercontent.com/gps-cs-s/AC9h4npLyIkWhYzwI-CA5ImootxrejpHu-xtLCSApmtXnYzaqwqa7QTO62t35KtoHCIgYgQq42A8xp0in2HwKQ7VGCW0CJwWAK2I4woB3wkLpc_nP6welNpcuN_EFmndfUOxSG_Y6Os=s1360-w1360-h1020-rw",
  },
  {
    title: "Quality That Speaks for Itself",
    src: "https://content3.jdmagicbox.com/v2/comp/mumbai/i8/022pxx22.xx22.200929132337.e1i8/catalogue/super-mutton-shop-thane-chicken-retailers-xi5dvi7qzh.jpg",
  },
  {
    title: "Tradition in Every Bite",
    src: "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nr18X4mTo4mQ8SLELojwMNoRmh3whS8KmrgqN47NK-sUdCqx6G1SA9XupmALySOWjfF7GPIZSmoTb4ufaxuXWIQKqEEhr7Tvz04MM3rJu1xI9dn-gplJGsGMEV3ngLKbircbDsz=s1360-w1360-h1020-rw",
  }
];

const grid = document.getElementById("cardGrid");

cards.forEach((card) => {
  const div = document.createElement("div");
  div.className = "card";
  div.innerHTML = `
    <img src="${card.src}" alt="${card.title}">
    <div class="overlay">${card.title}</div>
  `;
  grid.appendChild(div);
});

    const words = ["fresh meat", "juicy cuts", "farm quality", "better taste"];
    const flipBox = document.getElementById("flip-box");
    let index = 0;

    function showWord(word) {
      flipBox.innerHTML = ""; // Clear previous

      word.split("").forEach((char, i) => {
        const span = document.createElement("span");
        span.className = "flip-span";
        span.textContent = char;
        flipBox.appendChild(span);

        setTimeout(() => {
          span.classList.add("visible");
        }, i * 40);
      });
    }

    showWord(words[index]);

    setInterval(() => {
      index = (index + 1) % words.length;
      showWord(words[index]);
    }, 3000);


const searchInput = document.getElementById('searchInput');
const resultsContainer = document.getElementById('searchResults');

searchInput.addEventListener('input', () => {
  const query = searchInput.value.trim();
  if (query.length === 0) {
    resultsContainer.innerHTML = '';
    resultsContainer.classList.add('hidden');
    return;
  }

  fetch(`search_suggestions.php?q=${encodeURIComponent(query)}`)
    .then(res => res.json())
    .then(data => {
      if (data.length === 0) {
        resultsContainer.innerHTML = '<p class="p-2 text-sm text-gray-500">No results found</p>';
      } else {
        resultsContainer.innerHTML = data.map(item => `
          <div class="p-2 hover:bg-[#f3e7e8] cursor-pointer text-sm text-[#432c2d]" onclick="redirectToMenu('${item}')">
            ${item}
          </div>
        `).join('');
      }
      resultsContainer.classList.remove('hidden');
    });
});

function redirectToMenu(productName) {
  const encoded = encodeURIComponent(productName);
  window.location.href = `menuu.php?search=${encoded}`;
}

    function getCartCount() {
      const cart = JSON.parse(localStorage.getItem('cart')) || [];
      return cart.length;
    }

    function updateCartCount() {
      document.getElementById('cart-count').textContent = getCartCount();
    }

    function addToCart(id, name, price, weight) {
      let cart = JSON.parse(localStorage.getItem('cart')) || [];
      cart.push({ id, name, price, weight });
      localStorage.setItem('cart', JSON.stringify(cart));
      updateCartCount();
      alert(`${name} (${weight}g) added to cart.`);
    }

    document.addEventListener('DOMContentLoaded', updateCartCount);


