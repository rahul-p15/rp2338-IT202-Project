<?php
// Rahul Patel
// IT202 Section 002
// Phase 3 Assignment
// 03/13/2026
// rp2338@njit.edu

require_once('database.php');

if (!isset($_SESSION['login'])) {
    echo "<h2>You must be logged in.</h2>";
    exit();
}

$db = getDB();

$rug_code = $_POST['rug_code'];
$rug_name = $_POST['rug_name'];
$rug_description = $_POST['rug_description'];
$rug_material = $_POST['rug_material'];
$rug_size = $_POST['rug_size'];
$rug_buy_price = $_POST['rug_buy_price'];
$rug_sell_price = $_POST['rug_sell_price'];
$rug_type_id = $_POST['rug_type_id'];

$query = "INSERT INTO rugs
(rug_code, rug_name, rug_description, rug_material, rug_size, rug_type_id, rug_buy_price, rug_sell_price)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $db->prepare($query);

if (!$stmt) {
    die("Prepare failed: " . $db->error);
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
    echo "<p>$rug_name was added.</p>";
} else {
    echo "<h2>Error Adding Rug</h2>";
    echo "<p>" . $stmt->error . "</p>";
}

$db->close();
?>