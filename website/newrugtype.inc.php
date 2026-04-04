<!-- Rahul Patel
// IT202 Section 002
// Phase 3 Assignment
// 03/13/2026
// rp2338@njit.edu
-->
<?php


if (!isset($_SESSION['login'])) {
    $error = "You must be logged in.";
    include('error.php');
    exit();
}
?>

<h2>Add Rug Type</h2>

<form action="index.php?content=addrugtype" method="post">
    <label for="rug_type_code">Rug Type Code:</label>
    <input
        type="text"
        name="rug_type_code"
        id="rug_type_code"
        required
        minlength="2"
        maxlength="10"
    >
    <br><br>

    <label for="rug_type_name">Rug Type Name:</label>
    <input
        type="text"
        name="rug_type_name"
        id="rug_type_name"
        required
        minlength="10"
        maxlength="100"
    >
    <br><br>

    <label for="rug_type_aisle_number">Rug Type Aisle Number:</label>
    <input
        type="number"
        name="rug_type_aisle_number"
        id="rug_type_aisle_number"
        required
        min="1"
        max="100"
    >
    <br><br>

    <input type="submit" value="Add Rug Type">
</form>