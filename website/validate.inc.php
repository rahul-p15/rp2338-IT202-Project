<?php
session_start();
require_once('database.php');

$db = getDB();

$email = $_POST['email_address'];
$password = hash('sha256', $_POST['password']);

$sql = "SELECT * FROM rug_users WHERE email_address = ? AND password = ?";
$stmt = $db->prepare($sql);

if (!$stmt) {
    die("SQL Error: " . $db->error);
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
    echo "<h2>Sorry, login incorrect for the Rug Inventory Website</h2>";
}

$db->close();
?>