<?php
// login.php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Connect to MySQL
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $dbname = 'user_management';
    
    $conn = new mysqli($host, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Get form data
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Check if user exists
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // User found, verify password
        $userData = $result->fetch_assoc();
        if (password_verify($pass, $userData['password'])) {
            // Redirect to checkout.html after successful login
            header('Location: checkout.html');
            exit(); // Ensure no code below runs after redirection
        } else {
            echo "Invalid password!";
            exit();
        }
    } else {
        echo "User not found!";
        exit();
    }

    // Close connection
    $stmt->close();
    $conn->close();
}
?>
