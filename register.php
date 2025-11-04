<?php
include 'connect.php';

if (isset($_POST['signUp'])) {
    $firstName = $_POST['fName'];
    $lastName = $_POST['lName'];
    $email = $_POST['email'];
    $password = md5($_POST['password']); // Encrypt the password
    $role = $_POST['role'];

    // Check if the email already exists
    $checkEmail = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($checkEmail);

    if ($result->num_rows > 0) {
        echo "Email Address Already Exists";
    } else {
        // Insert user into the database
        $insertQuery = "INSERT INTO users (firstName, lastName, email, password, role) 
                        VALUES ('$firstName', '$lastName', '$email', '$password', '$role')";

        if ($conn->query($insertQuery) === TRUE) {
            // Redirect to the index.html page after successful registration
            header("Location: index.html");
            exit(); // Ensure no further code is executed after the redirect
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
?>





