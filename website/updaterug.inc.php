<?php
// Rahul Patel
// IT202 Section 002
// Phase 5 Assignment
// 04/17/2026
// rp2338@njit.edu

session_start();
require_once('database.php');

if (!isset($_SESSION['login'])) {
    $error = "You must be logged in.";
    include('error.php');
    exit();
}

$db = getDB();

$rug_id = filter_input(INPUT_POST, 'rug_id', FILTER_VALIDATE_INT);
$rug_code = trim($_POST['rug_code'] ?? '');
$rug_name = trim($_POST['rug_name'] ?? '');
$rug_material = trim($_POST['rug_material'] ?? '');
$rug_size = trim($_POST['rug_size'] ?? '');
$rug_type_id = filter_input(INPUT_POST, 'rug_type_id', FILTER_VALIDATE_INT);
$rug_buy_price = filter_input(INPUT_POST, 'rug_buy_price', FILTER_VALIDATE_FLOAT);
$rug_sell_price = filter_input(INPUT_POST, 'rug_sell_price', FILTER_VALIDATE_FLOAT);

if (
    !$rug_id || $rug_code === '' || $rug_name === '' || $rug_material === '' ||
    $rug_size === '' || !$rug_type_id || $rug_buy_price === false || $rug_sell_price === false
) {
    $error = "Invalid rug data.";
    include('error.php');
    exit();
}

$query = "UPDATE rugs
          SET rug_code = ?,
              rug_name = ?,
              rug_material = ?,
              rug_size = ?,
              rug_type_id = ?,
              rug_buy_price = ?,
              rug_sell_price = ?,
              date_time_updated = NOW()
          WHERE rug_id = ?";

$stmt = $db->prepare($query);

if (!$stmt) {
    $error = "Prepare failed: " . $db->error;
    include('error.php');
    exit();
}

$stmt->bind_param(
    "ssssiddi",
    $rug_code,
    $rug_name,
    $rug_material,
    $rug_size,
    $rug_type_id,
    $rug_buy_price,
    $rug_sell_price,
    $rug_id
);

if ($stmt->execute()) {
    header("Location: index.php?content=listrugs");
    exit();
} else {
    $error = "Error updating rug: " . $stmt->error;
    include('error.php');
    exit();
}
?>