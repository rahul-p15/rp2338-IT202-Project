<?php
// Rahul Patel
// IT202 Section 002
// Phase 5 Assignment
// 04/17/2026
// rp2338@njit.edu

require_once('database.php');

header('Content-Type: application/json');

$db = getDB();

$typeCount = 0;
$itemCount = 0;
$buyTotal = 0;
$sellTotal = 0;

$typeQuery = "SELECT COUNT(*) AS type_count FROM rugs_types";
$typeResult = $db->query($typeQuery);
if ($typeResult && $row = $typeResult->fetch_assoc()) {
    $typeCount = $row['type_count'];
}

$itemQuery = "SELECT COUNT(*) AS item_count,
                     SUM(rug_buy_price) AS buy_total,
                     SUM(rug_sell_price) AS sell_total
              FROM rugs";
$itemResult = $db->query($itemQuery);
if ($itemResult && $row = $itemResult->fetch_assoc()) {
    $itemCount = $row['item_count'];
    $buyTotal = $row['buy_total'] ?? 0;
    $sellTotal = $row['sell_total'] ?? 0;
}

echo json_encode([
    "type_count" => $typeCount,
    "item_count" => $itemCount,
    "buy_total" => number_format((float)$buyTotal, 2, '.', ''),
    "sell_total" => number_format((float)$sellTotal, 2, '.', '')
]);

$db->close();
?>