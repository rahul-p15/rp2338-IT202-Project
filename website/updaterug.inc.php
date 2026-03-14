<?php
// Rahul Patel
// IT202 Section 002
// Phase 3 Assignment
// 03/13/2026
// rp2338@njit.edu

require_once('database.php');

$db = getDB();

$rug_id = $_GET['rug_id'];

$query = "SELECT * FROM rugs WHERE rug_id = ?";
$stmt = $db->prepare($query);

if (!$stmt) {
    die("Prepare failed: " . $db->error);
}

$stmt->bind_param("i", $rug_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    ?>

    <h2>Update Rug</h2>

    <form action="index.php?content=changerug" method="post">
        <input type="hidden" name="rug_id" value="<?php echo $row['rug_id']; ?>">

        Rug Code:<br>
        <input type="text" name="rug_code" value="<?php echo $row['rug_code']; ?>"><br><br>

        Rug Name:<br>
        <input type="text" name="rug_name" value="<?php echo $row['rug_name']; ?>"><br><br>

        Description:<br>
        <textarea name="rug_description"><?php echo $row['rug_description']; ?></textarea><br><br>

        Material:<br>
        <input type="text" name="rug_material" value="<?php echo $row['rug_material']; ?>"><br><br>

        Size:<br>
        <input type="text" name="rug_size" value="<?php echo $row['rug_size']; ?>"><br><br>

        Rug Type ID:<br>
        <input type="text" name="rug_type_id" value="<?php echo $row['rug_type_id']; ?>"><br><br>

        Buy Price:<br>
        <input type="text" name="rug_buy_price" value="<?php echo $row['rug_buy_price']; ?>"><br><br>

        Sell Price:<br>
        <input type="text" name="rug_sell_price" value="<?php echo $row['rug_sell_price']; ?>"><br><br>

        <input type="submit" value="Update">
    </form>

    <?php
} else {
    echo "<h2>No rug found to update.</h2>";
}

$db->close();
?>