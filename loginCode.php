<?php
include_once('db_connection.php');
include_once('session.php');
include_once('redirect.php');

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Check if input is empty
if (empty($email) || empty($password)) {
    echo "Email and Password are required.";
    die;
}

// Use prepared statement to prevent SQL injection
// First get user row using email
$stmt = $conn->prepare("SELECT * FROM resume_users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
        // Success: set session and redirect
    } else {
        echo "Incorrect password";
    }
} else {
    echo "User Account Not Found";
}

?>
