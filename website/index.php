<?php
session_start();
?>


<!DOCTYPE html>
<html>
<head>
    <title>Rug Inventory Website</title>
</head>
<body>

<h1>Please Login to the Rug Inventory Website</h1>

<form method="POST" action="validate.inc.php">
    Email: <input type="text" name="email_address"><br><br>
    Password: <input type="password" name="password"><br><br>
    <input type="submit" value="Login">
</form>

</body>
</html>
