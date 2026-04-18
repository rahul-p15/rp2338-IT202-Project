<?php
// Rahul Patel
// IT202 Section 002
// Phase 5 Assignment
// 04/17/2026
// rp2338@njit.edu

require_once("rug.php");

$result = Rug::getAll();

echo "<h2>Rugs</h2>";
?>

<script>
function viewRug(id, code, name, material, size, typeId, buyPrice, sellPrice, created, updated) {
    alert(
        "Rug ID: " + id + "\n" +
        "Code: " + code + "\n" +
        "Name: " + name + "\n" +
        "Material: " + material + "\n" +
        "Size: " + size + "\n" +
        "Type ID: " + typeId + "\n" +
        "Buy Price: " + buyPrice + "\n" +
        "Sell Price: " + sellPrice + "\n" +
        "Created: " + created + "\n" +
        "Updated: " + updated
    );
}

function editRug(id, code, name, material, size, typeId, buyPrice, sellPrice) {
    document.getElementById('rug_id').value = id;
    document.getElementById('rug_code').value = code;
    document.getElementById('rug_name').value = name;
    document.getElementById('rug_material').value = material;
    document.getElementById('rug_size').value = size;
    document.getElementById('rug_type_id').value = typeId;
    document.getElementById('rug_buy_price').value = buyPrice;
    document.getElementById('rug_sell_price').value = sellPrice;
}

function validateRugForm() {
    let code = document.getElementById('rug_code').value.trim();
    let name = document.getElementById('rug_name').value.trim();
    let material = document.getElementById('rug_material').value.trim();
    let size = document.getElementById('rug_size').value.trim();
    let typeId = document.getElementById('rug_type_id').value.trim();
    let buyPrice = document.getElementById('rug_buy_price').value.trim();
    let sellPrice = document.getElementById('rug_sell_price').value.trim();

    if (code === "" || name === "" || material === "" || size === "" || typeId === "" || buyPrice === "" || sellPrice === "") {
        alert("All fields are required.");
        return false;
    }

    if (isNaN(typeId) || Number(typeId) <= 0) {
        alert("Rug Type ID must be greater than 0.");
        return false;
    }

    if (isNaN(buyPrice) || Number(buyPrice) < 0) {
        alert("Buy price must be 0 or greater.");
        return false;
    }

    if (isNaN(sellPrice) || Number(sellPrice) < 0) {
        alert("Sell price must be 0 or greater.");
        return false;
    }

    return true;
}

function confirmDeleteRug() {
    return confirm("Are you sure you want to delete this rug?");
}
</script>

<?php
if ($result && $result->num_rows > 0) {
    echo "<table border='1' cellpadding='6'>";
    echo "<tr>
            <th>ID</th>
            <th>Code</th>
            <th>Name</th>
            <th>Material</th>
            <th>Size</th>
            <th>Type ID</th>
            <th>Buy Price</th>
            <th>Sell Price</th>
            <th>Created</th>
            <th>Updated</th>
            <th>Actions</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {
        $id = htmlspecialchars($row['rug_id']);
        $code = htmlspecialchars($row['rug_code']);
        $name = htmlspecialchars($row['rug_name']);
        $material = htmlspecialchars($row['rug_material']);
        $size = htmlspecialchars($row['rug_size']);
        $typeId = htmlspecialchars($row['rug_type_id']);
        $buyPrice = htmlspecialchars($row['rug_buy_price']);
        $sellPrice = htmlspecialchars($row['rug_sell_price']);
        $created = htmlspecialchars($row['date_time_created']);
        $updated = htmlspecialchars($row['date_time_updated']);

        echo "<tr>";
        echo "<td>$id</td>";
        echo "<td>$code</td>";
        echo "<td>$name</td>";
        echo "<td>$material</td>";
        echo "<td>$size</td>";
        echo "<td>$typeId</td>";
        echo "<td>$buyPrice</td>";
        echo "<td>$sellPrice</td>";
        echo "<td>$created</td>";
        echo "<td>$updated</td>";
        echo "<td class='actions-cell'>
                <button type='button' onclick=\"viewRug('$id','$code','$name','$material','$size','$typeId','$buyPrice','$sellPrice','$created','$updated')\">View</button>
                <button type='button' onclick=\"editRug('$id','$code','$name','$material','$size','$typeId','$buyPrice','$sellPrice')\">Update</button>
                <form action='index.php?content=deleterug' method='post' style='display:inline;' onsubmit='return confirmDeleteRug();'>
                    <input type='hidden' name='rug_id' value='$id'>
                    <input type='submit' value='Delete'>
                </form>
              </td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "<h2>No rugs found.</h2>";
}
?>

<h2>Update Rug</h2>
<form action="index.php?content=updaterug" method="post" onsubmit="return validateRugForm();">
    <input type="hidden" id="rug_id" name="rug_id">

    <label>Rug Code:</label><br>
    <input type="text" id="rug_code" name="rug_code"><br><br>

    <label>Rug Name:</label><br>
    <input type="text" id="rug_name" name="rug_name"><br><br>

    <label>Rug Material:</label><br>
    <input type="text" id="rug_material" name="rug_material"><br><br>

    <label>Rug Size:</label><br>
    <input type="text" id="rug_size" name="rug_size"><br><br>

    <label>Rug Type ID:</label><br>
    <input type="number" id="rug_type_id" name="rug_type_id"><br><br>

    <label>Rug Buy Price:</label><br>
    <input type="number" step="0.01" id="rug_buy_price" name="rug_buy_price"><br><br>

    <label>Rug Sell Price:</label><br>
    <input type="number" step="0.01" id="rug_sell_price" name="rug_sell_price"><br><br>

    <input type="submit" value="Save Update">
</form>