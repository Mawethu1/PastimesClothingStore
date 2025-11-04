<?php
$servername = "localhost";  // Database server, typically localhost for local development
$username = "root";         // Default username for XAMPP MySQL
$password = "";             // Default password for XAMPP MySQL (blank by default)
$dbname = "pastimesclothingstore";  // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);  // Display error if connection fails
}
?>
