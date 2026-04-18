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

if (!$rug_id) {
    $error = "Invalid rug ID.";
    include('error.php');
    exit();
}

$query = "DELETE FROM rugs WHERE rug_id = ?";
$stmt = $db->prepare($query);

if (!$stmt) {
    $error = "Prepare failed: " . $db->error;
    include('error.php');
    exit();
}

$stmt->bind_param("i", $rug_id);

if ($stmt->execute()) {
    header("Location: index.php?content=listrugs");
    exit();
} else {
    $error = "Error deleting rug: " . $stmt->error;
    include('error.php');
    exit();
}
?>