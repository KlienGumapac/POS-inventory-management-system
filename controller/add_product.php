<?php
include '../database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_name = $_POST['product_name'];
    $quantity = $_POST['quantity'];
    $category = $_POST['category'];
    $brand = $_POST['brand'];
    $price = $_POST['price'];
    $expiration_date = !empty($_POST['expiration_date']) ? $_POST['expiration_date'] : null;

    $check_query = "SELECT COUNT(*) AS count FROM products WHERE product_name = ?";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("s", $product_name);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();

    if ($count > 0) {
        echo "<script>alert('Product already exists!'); window.history.back();</script>";
        exit;
    }

    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
        $image_name = $_FILES['product_image']['name'];
        $image_tmp = $_FILES['product_image']['tmp_name'];
        $image_size = $_FILES['product_image']['size'];

        // Check image size (max 2MB)
        if ($image_size > 2 * 1024 * 1024) {
            echo "<script>alert('Image size exceeds 2MB limit!'); window.history.back();</script>";
            exit;
        }

        // Generate a unique file name
        $new_image_name = uniqid() . "_" . $image_name;
        $upload_dir = '../uploads/';

        // Move uploaded file
        if (move_uploaded_file($image_tmp, $upload_dir . $new_image_name)) {
            // Prepare SQL insert
            $query = "INSERT INTO products (product_name, quantity, category, brand, price, product_image, expiration_date, created_at) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";

            $stmt = $conn->prepare($query);
            $stmt->bind_param("sissdss", $product_name, $quantity, $category, $brand, $price, $new_image_name, $expiration_date);

            if ($stmt->execute()) {
                echo "<script>alert('Product added successfully!'); window.location.href = '../pages/product.php';</script>";
            } else {
                echo "<script>alert('Error: " . $stmt->error . "'); window.history.back();</script>";
            }

            $stmt->close();
        } else {
            echo "<script>alert('Failed to upload image!'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Please upload an image.'); window.history.back();</script>";
    }
}

$conn->close();
?>
