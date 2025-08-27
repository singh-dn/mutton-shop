<?php
include("db.php"); // This should contain your DB connection

if (isset($_GET['query'])) {
  $search = trim($_GET['query']);
  $search = mysqli_real_escape_string($conn, $search);

  $sql = "SELECT * FROM products WHERE name LIKE '%$search%' OR description LIKE '%$search%'";
  $result = mysqli_query($conn, $sql);

  echo "<h2 style='padding: 20px;'>Search Results for: <em>$search</em></h2>";
  if (mysqli_num_rows($result) > 0) {
    echo "<div style='display:grid; grid-template-columns:repeat(auto-fill,minmax(200px,1fr)); gap:20px; padding:20px;'>";
    while ($row = mysqli_fetch_assoc($result)) {
      echo "<div style='border:1px solid #ccc; padding:10px; border-radius:8px; text-align:center;'>
              <h3 style='color:#e92933'>{$row['name']}</h3>
              <p>{$row['description']}</p>
              <p><strong>₹{$row['price']}</strong></p>
            </div>";
    }
    echo "</div>";
  } else {
    echo "<p style='padding: 20px;'>No items found for your search.</p>";
  }
} else {
  echo "<p style='padding: 20px;'>Invalid search query.</p>";
}
?>
