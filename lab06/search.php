<?php
include "auth.php";
isLogin();
include "db.php";
$search = $_GET["search"] ?? "";
$result = mysqli_query($conn, "SELECT name, owner, gender, type, birth FROM pet WHERE name LIKE '%$search%'");
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <title>Хайлт</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="pet.css">
</head>
<body>
    <?php include "../header.php"; ?>
    <div class="content pet">
    <?php include "menu.php"; ?>
    <form action="search.php" method="get">
        Name: <input type="text" name="search" value="<?= $search ?>">
        <input type="submit" value="Search">
    </form>
    <br>
    <table border="1">
        <tr><th>Name</th><th>Owner</th><th>Gender</th><th>Type</th><th>Birth</th></tr>
        <?php
        if ($result) {
            while ($r = mysqli_fetch_assoc($result)) {
                echo "<tr><td>$r[name]</td><td>$r[owner]</td><td>$r[gender]</td><td>$r[type]</td><td>$r[birth]</td></tr>";
            }
        }
        ?>
    </table>
    </div>
</body>
</html>
