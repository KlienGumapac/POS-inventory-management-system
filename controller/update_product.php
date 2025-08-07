<?php
include '../database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $expiration_date = !empty($_POST['expiration_date']) ? $_POST['expiration_date'] : null;

    // Get current image
    $stmt = $conn->prepare("SELECT product_image FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $stmt->bind_result($current_image);
    $stmt->fetch();
    $stmt->close();

    // Handle image upload
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/';
        $filename = basename($_FILES['product_image']['name']);
        $new_filename = time() . '_' . $filename;
        $target_path = $upload_dir . $new_filename;

        if (move_uploaded_file($_FILES['product_image']['tmp_name'], $target_path)) {
            $new_image = $new_filename;
        } else {
            $new_image = $current_image;
        }
    } else {
        $new_image = $current_image;
    }

    // Update query
    $stmt = $conn->prepare("UPDATE products SET product_name = ?, category = ?, quantity = ?, expiration_date = ?, product_image = ? WHERE id = ?");
    $stmt->bind_param("ssissi", $product_name, $category, $quantity, $expiration_date, $new_image, $product_id);

    if ($stmt->execute()) {
        echo "<script>
            alert('Product updated successfully!');
            window.location.href = '../pages/product.php';
        </script>";
    } else {
        echo "<script>
            alert('Failed to update product. Please try again.');
            window.location.href = '../pages/product.php';
        </script>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<script>
        alert('Invalid request method.');
        window.location.href = '../pages/product.php';
    </script>";
}
