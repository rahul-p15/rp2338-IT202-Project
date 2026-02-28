<?php
// Rahul Patel
// IT202 Section 002
// Phase 2 Assignment
// 02/26/2026
// rp2338@njit.edu

require_once("rugtype.php");

$rug_type_id = $_POST['RugTypeID'] ?? '';

if ($rug_type_id === '') {
    echo "<h2>Missing RugTypeID</h2>";
    exit();
}

$result = RugType::removeById((int)$rug_type_id);

if ($result) {
    echo "<h2>Rug Type #{$rug_type_id} successfully removed</h2>";
} else {
    echo "<h2>Error removing rug type</h2>";
}
?>