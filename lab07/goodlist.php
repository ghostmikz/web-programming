<?php
include "auth.php";
isLogin();
include "db.php";
include "cache.php";

$source = "MYSQL";
$key = "pet:list";
$rows = null;
$useCache = ($_GET["cache"] ?? "") !== "off";

if ($cache && $useCache) {
    $cached = $cache->get($key);
    if ($cached !== null) {
        $rows = json_decode($cached, true);
        $source = "REDIS";
    }
}

if ($rows === null) {
    $rows = [];
    $result = mysqli_query($conn, "SELECT * FROM pet");
    while ($r = mysqli_fetch_assoc($result)) {
        $rows[] = $r;
    }
    if ($cache && $useCache) {
        $cache->setex($key, 60, json_encode($rows));
    }
}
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
    <p>Үр дүн: <b><?= $source ?></b> - с уншив</p>
    <table border="1">
        <tr><th>Name</th><th>Owner</th><th>Gender</th><th>Type</th><th>Birth</th><th>Action</th></tr>
        <?php foreach ($rows as $r): ?>
            <?php $edit = "goodedit.php?petid=$r[petid]&name=" . urlencode($r["name"]) . "&owner=" . urlencode($r["owner"]) . "&gender=$r[gender]&type=" . urlencode($r["type"]) . "&birth=$r[birth]"; ?>
            <tr>
                <td><?= htmlspecialchars($r["name"]) ?></td>
                <td><?= htmlspecialchars($r["owner"]) ?></td>
                <td><?= $r["gender"] ?></td>
                <td><?= htmlspecialchars($r["type"]) ?></td>
                <td><?= $r["birth"] ?></td>
                <td><a href="gooddelete.php?petid=<?= $r["petid"] ?>" onclick="return confirm('Delete?')">Delete</a>, <a href="<?= $edit ?>">Edit</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
    </div>
</body>
</html>
