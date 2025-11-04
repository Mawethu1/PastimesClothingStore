<?php
session_start();
if ($_SESSION['role'] !== 'buyer') {
    header("Location: index.php");
    exit();
}
echo "Welcome, Buyer!";
?>
<a href="logout.php">Logout</a>
