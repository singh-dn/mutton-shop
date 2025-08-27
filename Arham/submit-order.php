<?php
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
header('Content-Type: application/json');

$config = [
    'host' => 'localhost',
    'user' => 'root',
    'pass' => '',
    'name' => 'mutton_shop'
];

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method', 405);
    }

    $required = ['name', 'phone', 'pickup_slot', 'cart', 'total'];
    foreach ($required as $field) {
        if (!isset($_POST[$field]) || empty($_POST[$field])) {
            throw new Exception("Missing required field: $field", 400);
        }
    }

    $name = trim($_POST['name']);
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $phone = preg_replace('/[^0-9]/', '', $_POST['phone']);
    $pickup_slot = trim($_POST['pickup_slot']);
    $cart = json_decode($_POST['cart'], true);
    $total = floatval($_POST['total']);

    if (strlen($phone) < 10) {
        throw new Exception('Invalid phone number', 400);
    }

    if (!is_array($cart) || empty($cart)) {
        throw new Exception('Invalid cart data', 400);
    }

    foreach ($cart as $i => $item) {
        if (
            empty($item['name']) ||
            !is_numeric($item['price']) ||
            empty($item['weight'])
        ) {
            throw new Exception("Invalid cart item format at index $i", 400);
        }
    }

    $conn = new mysqli($config['host'], $config['user'], $config['pass'], $config['name']);
    if ($conn->connect_error) {
        throw new Exception('Database connection failed', 500);
    }

    $delivery_method = "pickup";
    $payment_method = "cod";
    $conn->begin_transaction();

    try {
        $order_stmt = $conn->prepare("
            INSERT INTO orders (
                full_name, email, phone, pickup_time,
                delivery_method, payment_method, cart_data, total_price
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        if (!$order_stmt) throw new Exception('Failed to prepare order statement', 500);

        $cart_json = json_encode($cart);
        $order_stmt->bind_param(
            "sssssssd",
            $name, $email, $phone, $pickup_slot,
            $delivery_method, $payment_method,
            $cart_json, $total
        );

        if (!$order_stmt->execute()) throw new Exception('Failed to save order', 500);
        $order_id = $conn->insert_id;

        $item_stmt = $conn->prepare("
            INSERT INTO order_items (
                order_id, product_name, price, weight, item_total
            ) VALUES (?, ?, ?, ?, ?)
        ");
        if (!$item_stmt) throw new Exception('Failed to prepare items statement', 500);

        foreach ($cart as $item) {
            $weightVal = floatval(preg_replace('/[^0-9.]/', '', $item['weight']));
            $weightInKg = $weightVal / 1000;
            $item_total = floatval($item['price']) * $weightInKg;

            $item_stmt->bind_param(
                "isddd",
                $order_id,
                $item['name'],
                $item['price'],
                $weightVal,
                $item_total
            );
            if (!$item_stmt->execute()) throw new Exception('Failed to save order items', 500);
        }

        $conn->commit();
        ob_end_clean();

        // ✅ WhatsApp message
        $whatsappMessage = "🧾 NEW ORDER\nName: $name\nPhone: $phone\nPickup: $pickup_slot\nTotal: ₹$total";
        $whatsappLink = "https://api.whatsapp.com/send?phone=918208929058&text=" . urlencode($whatsappMessage);
        echo json_encode([
            'success' => true,
            'message' => 'Order placed successfully',
            'order_id' => $order_id,
            'redirect' => "thank_you.php?order_id=$order_id",
            'whatsapp' => $whatsappLink
        ]);

    } catch (Exception $e) {
        $conn->rollback();
        throw $e;
    }

} catch (Exception $e) {
    ob_end_clean();
    http_response_code($e->getCode() ?: 500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error_code' => $e->getCode()
    ]);
} finally {
    if (isset($order_stmt)) $order_stmt->close();
    if (isset($item_stmt)) $item_stmt->close();
    if (isset($conn)) $conn->close();
}
