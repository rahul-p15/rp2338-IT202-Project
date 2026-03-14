<?php
// Rahul Patel
// IT202 Section 002
// Phase 3 Assignment
// 03/13/2026
// rp2338@njit.edu

require_once('database.php');

$db = getDB();

$rug_type_id = $_GET['rug_type_id'];

$query = "SELECT * FROM rugs_types WHERE rug_type_id = ?";
$stmt = $db->prepare($query);

if (!$stmt) {
    die("Prepare failed: " . $db->error);
}

$stmt->bind_param("i", $rug_type_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    echo "<h2>Rug Type Details</h2>";
    echo "<p><strong>ID:</strong> " . $row['rug_type_id'] . "</p>";
    echo "<p><strong>Code:</strong> " . $row['rug_type_code'] . "</p>";
    echo "<p><strong>Name:</strong> " . $row['rug_type_name'] . "</p>";
    echo "<p><strong>Aisle Number:</strong> " . $row['rug_type_aisle_number'] . "</p>";
} else {
    echo "<h2>No rug type found.</h2>";
}

$db->close();
?>