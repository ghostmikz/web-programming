<?php
include "auth.php";
isLogin();
include "db.php";
$search = $_GET["search"] ?? "";

$like = "%" . $search . "%";
$stmt = mysqli_prepare($conn, "SELECT name, owner, gender, type, birth FROM pet WHERE name LIKE ?");
mysqli_stmt_bind_param($stmt, "s", $like);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <title>Хайлт (good)</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="pet.css">
</head>
<body>
    <?php include "../header.php"; ?>
    <div class="content pet">
    <?php include "menu.php"; ?>
    <form action="goodsearch.php" method="get">
        Name: <input type="text" name="search" value="<?= htmlspecialchars($search) ?>">
        <input type="submit" value="Search">
    </form>
    <br>
    <table border="1">
        <tr><th>Name</th><th>Owner</th><th>Gender</th><th>Type</th><th>Birth</th></tr>
        <?php
        while ($r = mysqli_fetch_assoc($result)) {
            $name = htmlspecialchars($r["name"]);
            $owner = htmlspecialchars($r["owner"]);
            $type = htmlspecialchars($r["type"]);
            echo "<tr><td>$name</td><td>$owner</td><td>$r[gender]</td><td>$type</td><td>$r[birth]</td></tr>";
        }
        ?>
    </table>
    </div>
</body>
</html>
