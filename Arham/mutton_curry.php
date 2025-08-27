<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Mutton Curry Recipe</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
    }
  </style>
</head>
<body class="bg-[#fdfbfb] text-[#2b1b1b]">
  <?php include "header.php" ?>

  <main class="max-w-4xl mx-auto mt-10 p-6 bg-white rounded-2xl shadow-md">
    <!-- Title -->
    <h1 class="text-4xl font-extrabold text-[#e92933] mb-2">🍛 Classic Mutton Curry Recipe</h1>

    <!-- Meta Info -->
    <div class="flex flex-wrap gap-4 text-[#994d51] text-base mb-6">
      <span>🕒 Prep Time: 20 mins</span>
      <span>🍳 Cook Time: 1 hr</span>
      <span>👨‍👩‍👧‍👦 Serves: 4</span>
    </div>

    <!-- Top Image -->
    <img 
      src="https://lh5.googleusercontent.com/proxy/fm5qZsQ1nm8HztsfW92BSx3XQKt1tl2miFs7fXnbRmwE5bmIR3ADNRXrG0h6fpcNpkggOK684pAHz0bkpBZTvZLVj8bIwot0-h0aDsU" 
      alt="Delicious mutton curry" 
      class="w-full h-80 object-cover rounded-xl mb-6"
    />

    <!-- Ingredients -->
    <h2 class="text-2xl font-bold border-b-2 border-[#f3e7e8] pb-2 mb-4">🧄 Ingredients</h2>

    <!-- Marination -->
    <h3 class="text-lg font-semibold mb-2">For Marination:</h3>
    <ul class="grid grid-cols-1 sm:grid-cols-2 list-disc pl-6 mb-6 gap-y-1">
      <li>500g mutton (bone-in)</li>
      <li>1 cup thick curd (yogurt)</li>
      <li>1 tbsp ginger-garlic paste</li>
      <li>1 tsp red chili powder</li>
      <li>½ tsp turmeric powder</li>
      <li>Salt to taste</li>
    </ul>

    <!-- Curry -->
    <h3 class="text-lg font-semibold mb-2">For Curry:</h3>
    <ul class="grid grid-cols-1 sm:grid-cols-2 list-disc pl-6 mb-8 gap-y-1">
      <li>2 medium onions (thinly sliced)</li>
      <li>2 tomatoes (pureed)</li>
      <li>2 tbsp oil or ghee</li>
      <li>1 tsp cumin seeds</li>
      <li>1 tsp garam masala</li>
      <li>1 tsp coriander powder</li>
      <li>1 bay leaf</li>
      <li>2-3 cloves</li>
      <li>1-inch cinnamon stick</li>
      <li>Fresh coriander for garnish</li>
    </ul>

    <!-- Instructions -->
    <h2 class="text-2xl font-bold border-b-2 border-[#f3e7e8] pb-2 mb-4">👨‍🍳 Instructions</h2>
    <ol class="list-decimal space-y-4 pl-6 text-base leading-relaxed">
      <li>Wash and clean the mutton thoroughly. Mix it with all marination ingredients and refrigerate for 1-2 hours.</li>
      <li>Heat oil in a large pan. Add cumin seeds, bay leaf, cloves, and cinnamon. Let them splutter.</li>
      <li>Add sliced onions and sauté until golden brown.</li>
      <li>Add ginger-garlic paste and cook until the raw smell disappears.</li>
      <li>Add pureed tomatoes, chili powder, turmeric, coriander powder, and salt. Cook until oil separates.</li>
      <li>Add marinated mutton and sauté for 10 minutes on medium flame.</li>
      <li>Add 1 cup water, cover, and cook on low heat for 40-45 mins or until mutton is tender.</li>
      <li>Sprinkle garam masala and garnish with fresh coriander before serving.</li>
    </ol>

    <!-- Bottom Image -->
    <img 
      src="https://www.indianhealthyrecipes.com/wp-content/uploads/2022/11/mutton-curry-recipe.jpg" 
      alt="Mutton curry served hot" 
      class="w-full h-80 object-cover rounded-xl my-6"
    />

    <!-- Tips -->
    <h2 class="text-2xl font-bold border-b-2 border-[#f3e7e8] pb-2 mb-4">💡 Cooking Tips</h2>
    <div class="bg-[#f8f3f3] p-4 rounded-xl">
      <ul class="list-disc pl-6 space-y-2 text-[#432c2d]">
        <li>Use pressure cooker if you're short on time (3–4 whistles on medium flame).</li>
        <li>Marinate longer for tender, flavorful meat.</li>
        <li>Use fresh ground spices for enhanced taste.</li>
        <li>Serve hot with steamed rice, naan, or roti.</li>
      </ul>
    </div>
  </main>
  <?php include "footer.php"; ?>

</body>
</html>
