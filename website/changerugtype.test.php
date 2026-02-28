<?php
// Rahul Patel
// IT202 Section 002
// Phase 2 Assignment
// 02/26/2026
// rp2338@njit.edu

require_once("rugtype.php");

$rug_type_id = $_POST['RugTypeID'] ?? '';
$rug_type_code = $_POST['RugTypeCode'] ?? '';
$rug_type_name = $_POST['RugTypeName'] ?? '';
$rug_type_aisle_number = $_POST['RugTypeAisleNumber'] ?? '';

if ($rug_type_id === '' || $rug_type_code === '' || $rug_type_name === '' || $rug_type_aisle_number === '') {
    echo "<h2>Missing required values</h2>";
    exit();
}

$rugType = new RugType((int)$rug_type_id, $rug_type_code, $rug_type_name, (int)$rug_type_aisle_number);
$result = $rugType->update();

if ($result) {
    echo "<h2>Rug Type #{$rug_type_id} successfully updated</h2>";
} else {
    echo "<h2>Error updating rug type</h2>";
}
?>