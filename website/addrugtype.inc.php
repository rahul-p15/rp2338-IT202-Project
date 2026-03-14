<?php
// Rahul Patel
// IT202 Section 002
// Phase 3 Assignment
// 03/13/2026
// rp2338@njit.edu

require_once('database.php');

echo "<h2>addrugtype.inc.php loaded</h2>";

if (!isset($_SESSION['login'])) {
    echo "<h2>You must be logged in.</h2>";
    exit();
}

$db = getDB();

$code = $_POST['rug_type_code'];
$name = $_POST['rug_type_name'];
$aisle = $_POST['rug_type_aisle_number'];

$query = "INSERT INTO rugs_types (rug_type_code, rug_type_name, rug_type_aisle_number)
VALUES (?, ?, ?)";

$stmt = $db->prepare($query);

if (!$stmt) {
    die("Prepare failed: " . $db->error);
}

$stmt->bind_param("ssi", $code, $name, $aisle);

if ($stmt->execute()) {
    echo "<h2>Rug Type Successfully Added</h2>";
    echo "<p>$name was added.</p>";
} else {
    echo "<h2>Error Adding Rug Type</h2>";
    echo "<p>" . $stmt->error . "</p>";
}

$db->close();
?>