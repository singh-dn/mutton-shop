<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

if ($order_id <= 0) {
    die("❌ Invalid Order ID");
}

// Connect to database
$conn = new mysqli("localhost", "root", "", "mutton_shop");
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

// Fetch order
$order_result = $conn->query("SELECT * FROM orders WHERE id = $order_id LIMIT 1");
if (!$order_result || $order_result->num_rows === 0) {
    die("❌ Order not found!");
}
$order = $order_result->fetch_assoc();

// Fetch order items
$items_result = $conn->query("SELECT * FROM order_items WHERE order_id = $order_id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Order Confirmed - #<?= $order_id ?></title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');
        body {
            margin: 0; padding: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 30px 40px;
            max-width: 700px;
            width: 90%;
        }
        h1 {
            color: #27ae60;
            text-align: center;
            margin-bottom: 15px;
            font-weight: 600;
        }
        .order-info {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }
        .order-info div {
            flex: 1 1 45%;
            margin-bottom: 15px;
            font-size: 1rem;
        }
        .order-info div strong {
            color: #e67e22;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #f7b733;
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        tr:hover {
            background-color: #ffe5b4;
        }
        tfoot td {
            font-weight: 600;
            font-size: 1.1rem;
            border-top: 2px solid #e67e22;
        }
        .thankyou {
            text-align: center;
            margin-bottom: 30px;
            font-size: 1.25rem;
            color: #27ae60;
            font-weight: 600;
        }
        .footer-note {
            font-size: 0.9rem;
            color: #555;
            text-align: center;
            margin-top: 25px;
        }
        @media (max-width: 600px) {
            .order-info div {
                flex: 1 1 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Order Confirmed!</h1>
        <p class="thankyou">Thank you for your purchase, <strong><?= htmlspecialchars($order['full_name']) ?></strong>!</p>

        <div class="order-info">
            <div><strong>Order ID:</strong> <?= $order['id'] ?></div>
            <div><strong>Pickup Time:</strong> <?= $order['pickup_time'] ?></div>
            <div><strong>Phone:</strong> <?= $order['phone'] ?></div>
            <div><strong>Total Price:</strong> ₹<?= number_format($order['total_price'], 2) ?></div>
        </div>

        <h2>Ordered Items</h2>
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Price (₹/kg)</th>
                    <th>Weight (g)</th>
                    <th>Total (₹)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $grand_total = 0;
                while ($item = $items_result->fetch_assoc()):
                    $grand_total += $item['item_total'];
                ?>
                <tr>
                    <td><?= htmlspecialchars($item['product_name']) ?></td>
                    <td>₹<?= number_format($item['price'], 2) ?></td>
                    <td><?= intval($item['weight']) ?>g</td>
                    <td>₹<?= number_format($item['item_total'], 2) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align:right;">Grand Total</td>
                    <td>₹<?= number_format($grand_total, 2) ?></td>
                </tr>
            </tfoot>
        </table>

        <p class="footer-note">Please keep your Order ID safe for pickup and future reference.</p>
    </div>
</body>
</html>
