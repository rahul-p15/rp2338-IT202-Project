<?php
session_start();
require_once('database.php');

$db = getDB();

$email = filter_input(INPUT_POST, 'email_address', FILTER_SANITIZE_EMAIL);
$password_input = filter_input(INPUT_POST, 'password', FILTER_UNSAFE_RAW);

if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Invalid email format.";
    include('error.php');
    exit();
}

if (!$password_input || trim($password_input) === '') {
    $error = "Password cannot be blank.";
    include('error.php');
    exit();
}

$password = hash('sha256', $password_input);

$sql = "SELECT * FROM rug_users WHERE email_address = ? AND password = ?";
$stmt = $db->prepare($sql);

if (!$stmt) {
    $error = "SQL Error: " . $db->error;
    include('error.php');
    exit();
}

$stmt->bind_param("ss", $email, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();

    $_SESSION['login'] = true;
    $_SESSION['emailAddress'] = $row['email_address'];
    $_SESSION['pronouns'] = $row['pronouns'];
    $_SESSION['firstName'] = $row['first_name'];
    $_SESSION['lastName'] = $row['last_name'];
    $_SESSION['phoneNumber'] = $row['phone_number'];

    header("Location: index.php");
    exit();
} else {
    $error = "Sorry, login incorrect for the Rug Inventory Website";
    include('error.php');
    exit();
}

$db->close();
?>