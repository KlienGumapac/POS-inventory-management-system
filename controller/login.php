<?php
session_start();
include '../database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $remember = isset($_POST['rememberMe']) ? true : false;

    if (empty($email) || empty($password)) {
        echo "<script>alert('Please fill in all fields.'); window.location.href='../pages/login.php';</script>";
        exit();
    }

    $query = "SELECT * FROM accounts WHERE email = '$email' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['email'] = $row['email'];
        $_SESSION['type'] = $row['type'];

        if ($remember) {
            setcookie('email', $email, time() + (86400 * 30), "/");
            setcookie('password', $password, time() + (86400 * 30), "/");
        } else {

            if (isset($_COOKIE['email'])) {
                setcookie('email', '', time() - 3600, "/");
            }
            if (isset($_COOKIE['password'])) {
                setcookie('password', '', time() - 3600, "/");
            }
        }

        if ($row['type'] == 'admin') {
            header("Location: ../pages/dashboard.php");
            exit();
        } elseif ($row['type'] == 'cashier') {
            header("Location: ../pages/pos.php");
            exit();
        } else {
            echo "<script>alert('Invalid user type.'); window.location.href='../pages/login.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Incorrect email or password.'); window.location.href='../pages/login.php';</script>";
        exit();
    }
} else {
    header("Location: ../pages/login.php");
    exit();
}
