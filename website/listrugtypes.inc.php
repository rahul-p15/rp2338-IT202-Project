<?php
// Rahul Patel
// IT202 Section 002
// Phase 2 Assignment
// 02/26/2026
// rp2338@njit.edu

require_once('rugtype.php');

$result = RugType::getAll();

echo "<h2>Rug Types</h2>";

if ($result && $result->num_rows > 0) {
    echo "<table border='1' cellpadding='6'>";
    echo "<tr>
            <th>rug_type_id</th>
            <th>rug_type_code</th>
            <th>rug_type_name</th>
            <th>rug_type_aisle_number</th>
            <th>date_time_created</th>
            <th>date_time_updated</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['rug_type_id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['rug_type_code']) . "</td>";
        echo "<td>" . htmlspecialchars($row['rug_type_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['rug_type_aisle_number']) . "</td>";
        echo "<td>" . htmlspecialchars($row['date_time_created']) . "</td>";
        echo "<td>" . htmlspecialchars($row['date_time_updated']) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "<h2>No rug types found</h2>";
}
?>