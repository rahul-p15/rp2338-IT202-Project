<?php
// Rahul Patel
// IT202 Section 002
// Phase 2 Assignment
// 02/26/2026
// rp2338@njit.edu

require_once("rug.php");

$result = Rug::getAll();

echo "<h2>Rugs</h2>";

if ($result && $result->num_rows > 0) {
    echo "<table border='1' cellpadding='6'>";
    echo "<tr>
            <th>rug_id</th>
            <th>rug_code</th>
            <th>rug_name</th>
            <th>rug_material</th>
            <th>rug_size</th>
            <th>rug_type_id</th>
            <th>rug_buy_price</th>
            <th>rug_sell_price</th>
            <th>date_time_created</th>
            <th>date_time_updated</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['rug_id'] . "</td>";
        echo "<td>" . $row['rug_code'] . "</td>";
        echo "<td>" . $row['rug_name'] . "</td>";
        echo "<td>" . $row['rug_material'] . "</td>";
        echo "<td>" . $row['rug_size'] . "</td>";
        echo "<td>" . $row['rug_type_id'] . "</td>";
        echo "<td>" . $row['rug_buy_price'] . "</td>";
        echo "<td>" . $row['rug_sell_price'] . "</td>";
        echo "<td>" . $row['date_time_created'] . "</td>";
        echo "<td>" . $row['date_time_updated'] . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "<h2>No rugs found.</h2>";
}
?>