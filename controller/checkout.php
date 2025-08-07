<?php
include '../database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $cart = $input['cart'] ?? [];
    $payment = $input['payment'] ?? [];

    if (!$cart || count($cart) === 0) {
        echo json_encode(['status' => 'error', 'message' => 'Cart is empty']);
        exit;
    }

    if (empty($payment['method'])) {
        echo json_encode(['status' => 'error', 'message' => 'Payment method is required']);
        exit;
    }

    // Create transaction
    $conn->query("INSERT INTO transactions () VALUES ()");
    $transaction_id = $conn->insert_id;

    foreach ($cart as $item) {
        $product_id = intval($item['id']);
        $quantity = intval($item['qty']);
        $price = floatval($item['price']);

        // Check stock
        $check = $conn->query("SELECT quantity FROM products WHERE id = $product_id");
        $row = $check->fetch_assoc();

        if ($row['quantity'] < $quantity) {
            echo json_encode(['status' => 'error', 'message' => 'Not enough stock for product ID: ' . $product_id]);
            exit;
        }

        // Deduct quantity
        $conn->query("UPDATE products SET quantity = quantity - $quantity WHERE id = $product_id");

        // Add to transaction items
        $stmt = $conn->prepare("INSERT INTO transaction_items (transaction_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiid", $transaction_id, $product_id, $quantity, $price);
        $stmt->execute();
    }

    // Save payment information (excluding passwords)
    $method = $payment['method'];
    $card_number = null;
    $gcash_number = null;

    if ($method === 'credit' || $method === 'debit') {
        $card_number = $payment['cardNumber'] ?? null;
    } elseif ($method === 'gcash') {
        $gcash_number = $payment['gcashNumber'] ?? null;
    }

    $stmt = $conn->prepare("INSERT INTO payments (transaction_id, method, card_number, gcash_number) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $transaction_id, $method, $card_number, $gcash_number);
    $stmt->execute();

    echo json_encode(['status' => 'success', 'message' => 'Transaction and payment recorded']);
}
