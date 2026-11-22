<?php
include "auth.php";
isLogin();
include "db.php";
$result = mysqli_query($conn, "SELECT * FROM pet");
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <title>Жагсаалт</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="pet.css">
</head>
<body>
    <?php include "../header.php"; ?>
    <div class="content pet">
    <?php include "menu.php"; ?>
    <table border="1">
        <tr><th>Name</th><th>Owner</th><th>Gender</th><th>Type</th><th>Birth</th><th>Action</th></tr>
        <?php
        while ($r = mysqli_fetch_assoc($result)) {
            $params = "petid=$r[petid]&name=" . urlencode($r["name"]) . "&owner=" . urlencode($r["owner"]) . "&gender=$r[gender]&type=" . urlencode($r["type"]) . "&birth=$r[birth]";
            echo "<tr><td>$r[name]</td><td>$r[owner]</td><td>$r[gender]</td><td>$r[type]</td><td>$r[birth]</td>";
            echo "<td><a href='delete.php?petid=$r[petid]' onclick=\"return confirm('Delete?')\">Delete</a>, <a href='edit.php?$params'>Edit (weak)</a>, <a href='goodedit.php?$params'>Edit (safe)</a></td></tr>";
        }
        ?>
    </table>
    </div>
</body>
</html>
