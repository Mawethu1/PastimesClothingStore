<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
echo "Welcome, Admin!";
?>
<a href="logout.php">Logout</a>
