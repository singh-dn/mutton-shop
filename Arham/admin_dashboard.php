<?php
session_start();
if (!isset($_SESSION['is_admin'])) {
    header("Location: admin-login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "mutton_shop");
$orders = $conn->query("SELECT * FROM orders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Orders</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

    <header class="bg-red-600 text-white p-4 shadow">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Admin Dashboard</h1>
            <a href="admin-login.php" class="text-white hover:underline">Logout</a>

        </div>
    </header>

    <main class="max-w-6xl mx-auto p-6">
        <h2 class="text-2xl font-semibold mb-4">📋 All Orders</h2>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white shadow-md rounded-lg overflow-hidden">
                <thead class="bg-gray-200">
                    <tr class="text-left text-sm text-gray-700 uppercase">
                        <th class="p-4">#</th>
                        <th class="p-4">Name</th>
                        <th class="p-4">Phone</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Pickup Time</th>
                        <th class="p-4">Total</th>
                        <th class="p-4">Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $orders->fetch_assoc()): ?>
                    <tr class="border-b hover:bg-gray-50 text-sm">
                        <td class="p-4"><?= $order['id'] ?></td>
                        <td class="p-4"><?= htmlspecialchars($order['full_name']) ?></td>
                        <td class="p-4"><?= $order['phone'] ?></td>
                        <td class="p-4"><?= htmlspecialchars($order['email']) ?></td>
                        <td class="p-4"><?= $order['pickup_time'] ?></td>
                        <td class="p-4 font-medium text-green-600">₹<?= number_format($order['total_price'], 2) ?></td>
                        <td class="p-4">
                            <a href="thank_you.php?order_id=<?= $order['id'] ?>" target="_blank" class="text-red-600 hover:underline">View</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>

    <footer class="text-center text-gray-500 text-sm mt-8 mb-4">
        &copy; <?= date("Y") ?> SUPER MUTTON SHOP | Admin Panel
    </footer>

</body>
</html>
