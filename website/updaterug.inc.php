<?php
// Rahul Patel
// IT202 Section 002
// Phase 3 Assignment
// 03/13/2026
// rp2338@njit.edu

session_start();
require_once('database.php');

if (!isset($_SESSION['login'])) {
    $error = "You must be logged in.";
    include('error.php');
    exit();
}

$db = getDB();

$rug_id = filter_input(INPUT_GET, 'rug_id', FILTER_VALIDATE_INT);

if ($rug_id === false || $rug_id === null) {
    $error = "Invalid rug ID.";
    include('error.php');
    exit();
}

$query = "SELECT * FROM rugs WHERE rug_id = ?";
$stmt = $db->prepare($query);

if (!$stmt) {
    $error = "Prepare failed: " . $db->error;
    include('error.php');
    exit();
}

$stmt->bind_param("i", $rug_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    ?>

    <h2>Update Rug</h2>

    <form action="index.php?content=changerug" method="post">
        <input type="hidden" name="rug_id" value="<?php echo htmlspecialchars($row['rug_id']); ?>">

        Rug Code:<br>
        <input
            type="text"
            name="rug_code"
            value="<?php echo htmlspecialchars($row['rug_code']); ?>"
            required
            minlength="2"
            maxlength="10"
        ><br><br>

        Rug Name:<br>
        <input
            type="text"
            name="rug_name"
            value="<?php echo htmlspecialchars($row['rug_name']); ?>"
            required
            minlength="10"
            maxlength="100"
        ><br><br>

        Description:<br>
        <textarea
            name="rug_description"
            required
            minlength="100"
            maxlength="255"
        ><?php echo htmlspecialchars($row['rug_description']); ?></textarea><br><br>

        Material:<br>
        <input
            type="text"
            name="rug_material"
            value="<?php echo htmlspecialchars($row['rug_material']); ?>"
            required
            minlength="3"
            maxlength="50"
        ><br><br>

        Size:<br>
        <input
            type="text"
            name="rug_size"
            value="<?php echo htmlspecialchars($row['rug_size']); ?>"
            required
            minlength="2"
            maxlength="30"
        ><br><br>

        Rug Type ID:<br>
        <input
            type="number"
            name="rug_type_id"
            value="<?php echo htmlspecialchars($row['rug_type_id']); ?>"
            required
            min="1"
            max="9999"
        ><br><br>

        Buy Price:<br>
        <input
            type="number"
            name="rug_buy_price"
            value="<?php echo htmlspecialchars($row['rug_buy_price']); ?>"
            required
            min="0.01"
            max="99999.99"
            step="0.01"
        ><br><br>

        Sell Price:<br>
        <input
            type="number"
            name="rug_sell_price"
            value="<?php echo htmlspecialchars($row['rug_sell_price']); ?>"
            required
            min="0.01"
            max="99999.99"
            step="0.01"
        ><br><br>

        <input type="submit" value="Update">
    </form>

    <?php
} else {
    echo "<h2>No rug found to update.</h2>";
}

$db->close();
?>