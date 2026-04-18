<?php
// Rahul Patel
// IT202 Section 002
// Phase 5 Assignment
// 04/17/2026
// rp2338@njit.edu

require_once('rugtype.php');

$result = RugType::getAll();

echo "<h2>Rug Types</h2>";
?>

<script>
function viewType(id, code, name, aisle, created, updated) {
    alert(
        "Rug Type ID: " + id + "\n" +
        "Code: " + code + "\n" +
        "Name: " + name + "\n" +
        "Aisle Number: " + aisle + "\n" +
        "Created: " + created + "\n" +
        "Updated: " + updated
    );
}

function editType(id, code, name, aisle) {
    document.getElementById('rug_type_id').value = id;
    document.getElementById('rug_type_code').value = code;
    document.getElementById('rug_type_name').value = name;
    document.getElementById('rug_type_aisle_number').value = aisle;
}

function validateTypeForm() {
    let code = document.getElementById('rug_type_code').value.trim();
    let name = document.getElementById('rug_type_name').value.trim();
    let aisle = document.getElementById('rug_type_aisle_number').value.trim();

    if (code === "" || name === "" || aisle === "") {
        alert("All fields are required.");
        return false;
    }

    if (isNaN(aisle) || Number(aisle) <= 0) {
        alert("Aisle number must be greater than 0.");
        return false;
    }

    return true;
}

function confirmDeleteType() {
    return confirm("Are you sure you want to delete this rug type?");
}
</script>

<?php
if ($result && $result->num_rows > 0) {
    echo "<table border='1' cellpadding='6'>";
    echo "<tr>
            <th>ID</th>
            <th>Code</th>
            <th>Name</th>
            <th>Aisle</th>
            <th>Created</th>
            <th>Updated</th>
            <th>Actions</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {
        $id = htmlspecialchars($row['rug_type_id']);
        $code = htmlspecialchars($row['rug_type_code']);
        $name = htmlspecialchars($row['rug_type_name']);
        $aisle = htmlspecialchars($row['rug_type_aisle_number']);
        $created = htmlspecialchars($row['date_time_created']);
        $updated = htmlspecialchars($row['date_time_updated']);

        echo "<tr>";
        echo "<td>$id</td>";
        echo "<td>$code</td>";
        echo "<td>$name</td>";
        echo "<td>$aisle</td>";
        echo "<td>$created</td>";
        echo "<td>$updated</td>";
        echo "<td class='actions-cell'>
                <button type='button' onclick=\"viewType('$id','$code','$name','$aisle','$created','$updated')\">View</button>
                <button type='button' onclick=\"editType('$id','$code','$name','$aisle')\">Update</button>
                <form action='index.php?content=deleterugtype' method='post' style='display:inline;' onsubmit='return confirmDeleteType();'>
                    <input type='hidden' name='rug_type_id' value='$id'>
                    <input type='submit' value='Delete'>
                </form>
              </td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "<h2>No rug types found</h2>";
}
?>

<h2>Update Rug Type</h2>
<form action="index.php?content=updaterugtype" method="post" onsubmit="return validateTypeForm();">
    <input type="hidden" id="rug_type_id" name="rug_type_id">

    <label>Rug Type Code:</label><br>
    <input type="text" id="rug_type_code" name="rug_type_code"><br><br>

    <label>Rug Type Name:</label><br>
    <input type="text" id="rug_type_name" name="rug_type_name"><br><br>

    <label>Aisle Number:</label><br>
    <input type="number" id="rug_type_aisle_number" name="rug_type_aisle_number"><br><br>

    <input type="submit" value="Save Update">
</form>