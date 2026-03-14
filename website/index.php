<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Rug Inventory Website</title>
</head>
<body>

<?php
if (!isset($_SESSION['login'])) {
?>
    <h1>Please Login to the Rug Inventory Website</h1>

    <form method="POST" action="validate.inc.php">
        Email: <input type="text" name="email_address"><br><br>
        Password: <input type="password" name="password"><br><br>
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

        case "changerug":
            include("changerug.inc.php");
            break;

        case "displayrug":
            include("displayrug.inc.php");
            break;

        case "displayrugtype":
            include("displayrugtype.inc.php");
            break;

        case "displayrug":
            include("displayrug.inc.php");
            break;
        
        case "updaterug":
            include("updaterug.inc.php");
            break;
            
        case "changerug":
            include("changerug.inc.php");
            break;

        case "logout":
            session_destroy();
            echo "<p>You have been logged out.</p>";
            break;

        default:
            echo "<h2>Welcome to the Rug Inventory Website</h2>";
            echo "<p>Please choose an option from the navigation bar.</p>";
            break;
    }

    include("footer.inc.php");
}
?>

</body>
</html>