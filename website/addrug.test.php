<?php
// Rahul Patel
// IT202 Section 002
// Phase 2 Assignment
// 02/26/2026
// rp2338@njit.edu

require_once("rug.php");

$rug_id = $_POST['RugID'] ?? '';
$rug_code = $_POST['RugCode'] ?? '';
$rug_name = $_POST['RugName'] ?? '';
$rug_description = $_POST['RugDescription'] ?? '';
$rug_material = $_POST['RugMaterial'] ?? '';
$rug_size = $_POST['RugSize'] ?? '';
$rug_type_id = $_POST['RugTypeID'] ?? '';
$rug_buy_price = $_POST['RugBuyPrice'] ?? '';
$rug_sell_price = $_POST['RugSellPrice'] ?? '';

if ($rug_id === '' || $rug_code === '' || $rug_name === '' || $rug_description === '' || $rug_material === '' || $rug_size === '' || $rug_type_id === '' || $rug_buy_price === '' || $rug_sell_price === '') {
    echo "<h2>Missing required values</h2>";
    exit();
}

$rug = new Rug(
    (int)$rug_id,
    $rug_code,
    $rug_name,
    $rug_description,
    $rug_material,
    $rug_size,
    (int)$rug_type_id,
    (float)$rug_buy_price,
    (float)$rug_sell_price
);

$result = $rug->save();

if ($result) {
    echo "<h2>New Rug #{$rug_id} successfully added</h2>";
    echo "<h2>{$rug_code}, {$rug_name}</h2>";
} else {
    echo "<h2>Error adding rug</h2>";
}
?>