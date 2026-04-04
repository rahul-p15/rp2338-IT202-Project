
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

<h2>Add New Rug</h2>

<form action="index.php?content=addrug" method="post">
    <label for="rug_code">Rug Code:</label>
    <input
        type="text"
        name="rug_code"
        id="rug_code"
        required
        minlength="2"
        maxlength="10"
    >
    <br><br>

    <label for="rug_name">Rug Name:</label>
    <input
        type="text"
        name="rug_name"
        id="rug_name"
        required
        minlength="10"
        maxlength="100"
    >
    <br><br>

    <label for="rug_description">Rug Description:</label>
    <textarea
        name="rug_description"
        id="rug_description"
        required
        minlength="100"
        maxlength="255"
    ></textarea>
    <br><br>

    <label for="rug_material">Rug Material:</label>
    <input
        type="text"
        name="rug_material"
        id="rug_material"
        required
        minlength="3"
        maxlength="50"
    >
    <br><br>

    <label for="rug_size">Rug Size:</label>
    <input
        type="text"
        name="rug_size"
        id="rug_size"
        required
        minlength="2"
        maxlength="30"
    >
    <br><br>

    <label for="rug_type_id">Rug Type ID:</label>
    <input
        type="number"
        name="rug_type_id"
        id="rug_type_id"
        required
        min="1"
        max="9999"
    >
    <br><br>

    <label for="rug_buy_price">Rug Buy Price:</label>
    <input
        type="number"
        name="rug_buy_price"
        id="rug_buy_price"
        required
        min="0.01"
        max="99999.99"
        step="0.01"
    >
    <br><br>

    <label for="rug_sell_price">Rug Sell Price:</label>
    <input
        type="number"
        name="rug_sell_price"
        id="rug_sell_price"
        required
        min="0.01"
        max="99999.99"
        step="0.01"
    >
    <br><br>

    <input type="submit" value="Add Rug">
</form>