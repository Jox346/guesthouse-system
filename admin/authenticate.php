<?php
// Start the session and include the database connection
session_start();
require '../database/connection.php';

// Check if the form is submitted
$username = trim($_POST['username']);
$password = $_POST['password'];

// Prepare and execute the SQL statement to fetch the user
$stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();

// Get the result
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

// Verify the password
if ($admin && password_verify($password, $admin['password'])) {
    // Password is correct, set session variables
    $_SESSION['admin_id'] = $admin['admin_id'];
    $_SESSION['admin_username'] = $admin['username'];

    // Redirect to the admin dashboard
    header("Location: dashboard.php");
    exit();
} else {
    // Invalid credentials, redirect back to login with an error message
    $_SESSION['error'] = "Invalid username or password.";
    header("Location: login.php?error=1");
    exit();
}

?>