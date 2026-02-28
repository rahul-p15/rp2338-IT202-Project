<?php
// Rahul Patel
// IT202 Section 002
// Phase 2 Assignment
// 02/26/2026
// rp2338@njit.edu

require_once("rug.php");

$rug_id = $_POST['RugID'] ?? '';

if ($rug_id === '') {
    echo "<h2>Missing RugID</h2>";
    exit();
}

$result = Rug::removeById((int)$rug_id);

if ($result) {
    echo "<h2>Rug #{$rug_id} successfully removed</h2>";
} else {
    echo "<h2>Error removing rug</h2>";
}
?>