<?php
session_start();
if ($_SESSION['role'] !== 'seller') {
    header("Location: index.php");
    exit();
}
echo "Welcome, Seller!";
?>
<a href="logout.php">Logout</a>
