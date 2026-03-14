<?php
// Rahul Patel
// IT202 Section 002
// Phase 3 Assignment
// 03/13/2026
// rp2338@njit.edu

require_once('database.php');

$db = getDB();

$rug_id = $_GET['rug_id'];

$query = "SELECT * FROM rugs WHERE rug_id = ?";
$stmt = $db->prepare($query);

if (!$stmt) {
    die("Prepare failed: " . $db->error);
}

$stmt->bind_param("i", $rug_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    echo "<h2>Rug Details</h2>";
    echo "<p><strong>Rug ID:</strong> " . $row['rug_id'] . "</p>";
    echo "<p><strong>Rug Code:</strong> " . $row['rug_code'] . "</p>";
    echo "<p><strong>Rug Name:</strong> " . $row['rug_name'] . "</p>";
    echo "<p><strong>Description:</strong> " . $row['rug_description'] . "</p>";
    echo "<p><strong>Material:</strong> " . $row['rug_material'] . "</p>";
    echo "<p><strong>Size:</strong> " . $row['rug_size'] . "</p>";
    echo "<p><strong>Type ID:</strong> " . $row['rug_type_id'] . "</p>";
    echo "<p><strong>Buy Price:</strong> " . $row['rug_buy_price'] . "</p>";
    echo "<p><strong>Sell Price:</strong> " . $row['rug_sell_price'] . "</p>";

    echo '<form action="index.php" method="get">';
    echo '<input type="hidden" name="content" value="updaterug">';
    echo '<input type="hidden" name="rug_id" value="' . $row['rug_id'] . '">';
    echo '<input type="submit" value="Update">';
    echo '</form>';

} else {
    echo "<h2>No rug found.</h2>";
}

$db->close();
?>