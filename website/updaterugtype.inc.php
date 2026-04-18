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

$rug_type_id = filter_input(INPUT_POST, 'rug_type_id', FILTER_VALIDATE_INT);
$rug_type_code = trim(filter_input(INPUT_POST, 'rug_type_code', FILTER_SANITIZE_SPECIAL_CHARS));
$rug_type_name = trim(filter_input(INPUT_POST, 'rug_type_name', FILTER_SANITIZE_SPECIAL_CHARS));
$rug_type_aisle_number = filter_input(INPUT_POST, 'rug_type_aisle_number', FILTER_VALIDATE_INT);

if (
    $rug_type_id === false || $rug_type_id === null ||
    empty($rug_type_code) ||
    empty($rug_type_name) ||
    $rug_type_aisle_number === false || $rug_type_aisle_number === null
) {
    $error = "Invalid rug type data.";
    include('error.php');
    exit();
}

$query = "UPDATE rugs_types
          SET rug_type_code = ?,
              rug_type_name = ?,
              rug_type_aisle_number = ?,
              date_time_updated = NOW()
          WHERE rug_type_id = ?";

$stmt = $db->prepare($query);

if (!$stmt) {
    $error = "Prepare failed: " . $db->error;
    include('error.php');
    exit();
}

$stmt->bind_param(
    "ssii",
    $rug_type_code,
    $rug_type_name,
    $rug_type_aisle_number,
    $rug_type_id
);

if ($stmt->execute()) {
    header("Location: index.php?content=listrugtypes");
    exit();
} else {
    $error = "Error updating rug type: " . $stmt->error;
    include('error.php');
    exit();
}
?>