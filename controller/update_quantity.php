<?php
include '../database.php';

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    // Update product quantity
    $query = "UPDATE products SET quantity = quantity + ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $quantity, $product_id);

    if ($stmt->execute()) {
        echo "<script>alert('Quantity updated successfully!'); window.location.href = '../pages/product.php';</script>";
    } else {
        echo "<script>alert('Error updating quantity!'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
