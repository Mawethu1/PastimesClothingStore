<?php
include 'connect.php';

if (isset($_POST['signIn'])) {
    $email = $_POST['email'];
    $password = md5($_POST['password']); // Password encryption

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        session_start();
        $row = $result->fetch_assoc();
        $_SESSION['email'] = $row['email'];
        $_SESSION['role'] = $row['role']; // Save user role in session

        // Redirect based on role
        if ($row['role'] === 'admin') {
            header("Location: admin_dashboard.php");
        } elseif ($row['role'] === 'seller') {
            header("Location: seller_dashboard.php");
        } elseif ($row['role'] === 'buyer') {
            header("Location: buyer_dashboard.php");
        }
        exit();
    } else {
        echo "Email or password is incorrect.";
    }
}
?>

