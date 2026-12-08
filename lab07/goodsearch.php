<?php
include "auth.php";
isLogin();
include "db.php";
include "cache.php";

$search = $_GET["search"] ?? "";
$source = "MYSQL";
$rows = null;
$key = "pet:search:" . $search;
$useCache = ($_GET["cache"] ?? "") !== "off";

if ($search !== "" && $cache && $useCache) {
    $cached = $cache->get($key);
    if ($cached !== null) {
        $rows = json_decode($cached, true);
        $source = "REDIS";
    }
}

if ($rows === null) {
    $rows = [];
    $like = "%" . $search . "%";
    $stmt = mysqli_prepare($conn, "SELECT name, owner, gender, type, birth FROM pet WHERE name LIKE ?");
    mysqli_stmt_bind_param($stmt, "s", $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($r = mysqli_fetch_assoc($result)) {
        $rows[] = $r;
    }
    if ($search !== "" && $cache && $useCache) {
        $cache->setex($key, 600, json_encode($rows));
    }
}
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
    <form action="goodsearch.php" method="get">
        Хайх тэжээвэр амьтны нэр:
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>">
        <input type="submit" value="Хайх">
    </form>
    <br>
    <?php if ($search !== ""): ?>
        <p>Үр дүн: <b><?= $source ?></b> - с уншив</p>
    <?php endif; ?>
    <table border="1">
        <tr><th>Name</th><th>Owner</th><th>Gender</th><th>Type</th><th>Birth</th></tr>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r["name"]) ?></td>
                <td><?= htmlspecialchars($r["owner"]) ?></td>
                <td><?= $r["gender"] ?></td>
                <td><?= htmlspecialchars($r["type"]) ?></td>
                <td><?= $r["birth"] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    </div>
</body>
</html>
