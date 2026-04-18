<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Rug Inventory Website</title>
    <link rel="icon" type="image/png" href="favicon.png">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
if (!isset($_SESSION['login'])) {
?>
    <h1 class="login-title">Please Login to the Rug Inventory Website</h1>

    <form class="login-form" method="POST" action="validate.inc.php">
        <label for="email_address">Email:</label><br>
        <input type="email" name="email_address" id="email_address" required><br><br>

        <label for="password">Password:</label><br>
        <input type="password" name="password" id="password" required><br><br>

        <input type="submit" value="Login">
    </form>
<?php
} else {
    include("header.inc.php");
    include("nav.inc.php");

    $content = $_GET['content'] ?? "home";

    switch ($content) {
        case "listrugtypes":
            include("listrugtypes.inc.php");
            break;

        case "newrugtype":
            include("newrugtype.inc.php");
            break;

        case "addrugtype":
            include("addrugtype.inc.php");
            break;

        case "updaterugtype":
            include("updaterugtype.inc.php");
            break;

        case "deleterugtype":
            include("deleterugtype.inc.php");
            break;

        case "displayrugtype":
            include("displayrugtype.inc.php");
            break;

        case "listrugs":
            include("listrugs.inc.php");
            break;

        case "newrug":
            include("newrug.inc.php");
            break;

        case "addrug":
            include("addrug.inc.php");
            break;

        case "updaterug":
            include("updaterug.inc.php");
            break;

        case "deleterug":
            include("deleterug.inc.php");
            break;

        case "changerug":
            include("changerug.inc.php");
            break;

        case "displayrug":
            include("displayrug.inc.php");
            break;

        case "logout":
            session_destroy();
            echo "<p>You have been logged out.</p>";
            break;

        case "home":
        default:
            echo "<div class='message-box'>";
            echo "<h2>Welcome to the Rug Inventory Website</h2>";
            echo "<p>Please choose an option from the navigation bar.</p>";
            echo "</div>";
            
            echo "<div class='inventory-box'>";
            echo "<h3>Real Time Inventory Info</h3>";
            echo "<p>Type Count: <span id='type_count'>Loading...</span></p>";
            echo "<p>Item Count: <span id='item_count'>Loading...</span></p>";
            echo "<p>Buy Price Total: $<span id='buy_total'>Loading...</span></p>";
            echo "<p>Sell Price Total: $<span id='sell_total'>Loading...</span></p>";
            echo "</div>";
            ?>
            <script>
            function loadInventoryInfo() {
                fetch('inventoryinfo.inc.php')
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('type_count').textContent = data.type_count;
                        document.getElementById('item_count').textContent = data.item_count;
                        document.getElementById('buy_total').textContent = data.buy_total;
                        document.getElementById('sell_total').textContent = data.sell_total;
                    })
                    .catch(error => {
                        console.log('Error loading inventory info:', error);
                    });
            }

            loadInventoryInfo();
            setInterval(loadInventoryInfo, 5000);
            </script>
            <?php
            break;
    }

    include("footer.inc.php");
}
?>

</body>
</html>