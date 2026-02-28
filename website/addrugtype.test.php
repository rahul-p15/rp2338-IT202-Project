<?php
// Rahul Patel
// IT202 Section 002
// Phase 1 Assignment
// 02/13/2026
// rp2338@njit.edu

require_once('rugtype.php');

$rug_type_id = $_POST['RugTypeID'] ?? '';
$rug_type_code = $_POST['RugTypeCode'] ?? '';
$rug_type_name = $_POST['RugTypeName'] ?? '';
$rug_type_aisle_number = $_POST['RugTypeAisleNumber'] ?? '';

if ($rug_type_id === '' || $rug_type_code === '' || $rug_type_name === '' || $rug_type_aisle_number === '') {
    echo "<h2>Missing required values</h2>";
    exit();
}

$rugType = new RugType((int)$rug_type_id, $rug_type_code, $rug_type_name, (int)$rug_type_aisle_number);
$result = $rugType->save();

if ($result) {
    echo "<h2>New Rug Type #{$rug_type_id} successfully added</h2>";
    echo "<h2>Type Code: {$rug_type_code}</h2>";
    echo "<h2>Type Name: {$rug_type_name}</h2>";
    echo "<h2>Aisle Number: {$rug_type_aisle_number}</h2>";
} else {
    echo "<h2>Error adding rug type</h2>";
}
?>