<nav>
<a href="index.php">Home</a> |
<a href="index.php?content=listrugtypes">List Rug Types</a> |
<a href="index.php?content=newrugtype">Add New Rug Type</a> |
<a href="index.php?content=listrugs">List Rugs</a> |
<a href="index.php?content=newrug">Add New Rug</a>
<a href="index.php?content=logout">Logout</a>

<hr>

    <form action="index.php" method="get">
        <input type="hidden" name="content" value="displayrug">
        Search Rug by ID:
        <input type="text" name="rug_id">
        <input type="submit" value="Search Rug">
    </form>

    <br>

    <form action="index.php" method="get">
        <input type="hidden" name="content" value="displayrugtype">
        Search Rug Type by ID:
        <input type="text" name="rug_type_id">
        <input type="submit" value="Search Rug Type">
    </form>
</nav>
<hr>