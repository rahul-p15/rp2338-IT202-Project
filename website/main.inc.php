<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome - Rug Inventory</title>
</head>
<body>

<h1>Welcome 
<?php echo $_SESSION['firstName'] . " " . $_SESSION['lastName']; ?>
(<?php echo $_SESSION['pronouns']; ?>)
</h1>

<p>Email: <?php echo $_SESSION['emailAddress']; ?></p>
<p>Phone: <?php echo $_SESSION['phoneNumber']; ?></p>

<a href="logout.inc.php">Logout</a>

</body>
</html>
