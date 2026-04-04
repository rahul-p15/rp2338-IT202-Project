<?php
// Rahul Patel
// IT202 Section 002
// Phase 3 Assignment
// 03/13/2026
// rp2338@njit.edu

require_once('database.php');

if (!isset($_SESSION['login'])) {
    $error = "You must be logged in.";
    include('error.php');
    exit();
}

$db = getDB();

$rug_code = trim(filter_input(INPUT_POST, 'rug_code', FILTER_SANITIZE_SPECIAL_CHARS));
$rug_name = trim(filter_input(INPUT_POST, 'rug_name', FILTER_SANITIZE_SPECIAL_CHARS));
$rug_description = trim(filter_input(INPUT_POST, 'rug_description', FILTER_SANITIZE_SPECIAL_CHARS));
$rug_material = trim(filter_input(INPUT_POST, 'rug_material', FILTER_SANITIZE_SPECIAL_CHARS));
$rug_size = trim(filter_input(INPUT_POST, 'rug_size', FILTER_SANITIZE_SPECIAL_CHARS));
$rug_buy_price = filter_input(INPUT_POST, 'rug_buy_price', FILTER_VALIDATE_FLOAT);
$rug_sell_price = filter_input(INPUT_POST, 'rug_sell_price', FILTER_VALIDATE_FLOAT);
$rug_type_id = filter_input(INPUT_POST, 'rug_type_id', FILTER_VALIDATE_INT);

if ($rug_code === '' || strlen($rug_code) < 2 || strlen($rug_code) > 10) {
    $error = "Rug Code must be between 2 and 10 characters.";
    include('error.php');
    exit();
}

if ($rug_name === '' || strlen($rug_name) < 10 || strlen($rug_name) > 100) {
    $error = "Rug Name must be between 10 and 100 characters.";
    include('error.php');
    exit();
}

if ($rug_description === '' || strlen($rug_description) < 100 || strlen($rug_description) > 255) {
    $error = "Description must be between 100 and 255 characters.";
    include('error.php');
    exit();
}

if ($rug_material === '' || strlen($rug_material) < 3 || strlen($rug_material) > 50) {
    $error = "Material must be between 3 and 50 characters.";
    include('error.php');
    exit();
}

if ($rug_size === '' || strlen($rug_size) < 2 || strlen($rug_size) > 30) {
    $error = "Size must be between 2 and 30 characters.";
    include('error.php');
    exit();
}

if ($rug_type_id === false || !is_int($rug_type_id)) {
    $error = "Rug Type ID must be a valid integer.";
    include('error.php');
    exit();
}

if ($rug_buy_price === false || !is_float($rug_buy_price)) {
    $error = "Buy Price must be a valid number.";
    include('error.php');
    exit();
}

if ($rug_sell_price === false || !is_float($rug_sell_price)) {
    $error = "Sell Price must be a valid number.";
    include('error.php');
    exit();
}

$query = "INSERT INTO rugs
(rug_code, rug_name, rug_description, rug_material, rug_size, rug_type_id, rug_buy_price, rug_sell_price)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $db->prepare($query);

if (!$stmt) {
    $error = "Prepare failed: " . $db->error;
    include('error.php');
    exit();
}

$stmt->bind_param(
    "sssssidd",
    $rug_code,
    $rug_name,
    $rug_description,
    $rug_material,
    $rug_size,
    $rug_type_id,
    $rug_buy_price,
    $rug_sell_price
);

if ($stmt->execute()) {
    echo "<h2>Rug Successfully Added</h2>";
    echo "<p>" . htmlspecialchars($rug_name) . " was added.</p>";
    echo "<p><a href='index.php?content=listrugs'>View Rugs</a></p>";
} else {
    $error = "Error Adding Rug: " . $stmt->error;
    include('error.php');
    exit();
}

$db->close();
?>