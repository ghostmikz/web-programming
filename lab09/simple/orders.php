<?php
include "db.php";
$result = mysqli_query($conn, "SELECT orderid, product, amount, status, created FROM simple_orders ORDER BY orderid DESC");
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <title>Захиалгууд</title>
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="qpay.css">
</head>
<body>
    <?php include "../../header.php"; ?>
    <div class="content qpay">
    <?php include "menu.php"; ?>
    <table border="1">
        <tr><th>#</th><th>Бараа</th><th>Дүн</th><th>Төлөв</th><th>Огноо</th><th></th></tr>
        <?php while ($r = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $r["orderid"] ?></td>
            <td><?= htmlspecialchars($r["product"]) ?></td>
            <td><?= $r["amount"] ?>₮</td>
            <td class="<?= $r["status"] == "PAID" ? "paid" : "" ?>"><?= $r["status"] ?></td>
            <td><?= $r["created"] ?></td>
            <td><a href="pay.php?id=<?= $r["orderid"] ?>">Харах</a></td>
        </tr>
        <?php } ?>
    </table>
    </div>
</body>
</html>
