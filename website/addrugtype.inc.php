<?php
// Rahul Patel
// IT202 Section 002
// Phase 3 Assignment --- UPDATED PHASE 4 ASSIGNMENT
// 03/13/2026
// rp2338@njit.edu

require_once('database.php');

if (!isset($_SESSION['login'])) {
    $error = "You must be logged in.";
    include('error.php');
    exit();
}

$db = getDB();

$code = trim(filter_input(INPUT_POST, 'rug_type_code', FILTER_SANITIZE_SPECIAL_CHARS));
$name = trim(filter_input(INPUT_POST, 'rug_type_name', FILTER_SANITIZE_SPECIAL_CHARS));
$aisle = filter_input(INPUT_POST, 'rug_type_aisle_number', FILTER_VALIDATE_INT);

if ($code === '' || strlen($code) < 2 || strlen($code) > 10) {
    $error = "Rug Type Code must be between 2 and 10 characters.";
    include('error.php');
    exit();
}

if ($name === '' || strlen($name) < 10 || strlen($name) > 100) {
    $error = "Rug Type Name must be between 10 and 100 characters.";
    include('error.php');
    exit();
}

if ($aisle === false || !is_int($aisle)) {
    $error = "Aisle Number must be a valid integer.";
    include('error.php');
    exit();
}

$query = "INSERT INTO rugs_types (rug_type_code, rug_type_name, rug_type_aisle_number)
VALUES (?, ?, ?)";

$stmt = $db->prepare($query);

if (!$stmt) {
    $error = "Prepare failed: " . $db->error;
    include('error.php');
    exit();
}

$stmt->bind_param("ssi", $code, $name, $aisle);

if ($stmt->execute()) {
    echo "<h2>Rug Type Successfully Added</h2>";
    echo "<p>" . htmlspecialchars($name) . " was added.</p>";
    echo "<p><a href='index.php?content=listrugtypes'>View Rug Types</a></p>";
} else {
    $error = "Error Adding Rug Type: " . $stmt->error;
    include('error.php');
    exit();
}

$db->close();
?>