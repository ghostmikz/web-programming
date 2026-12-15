<?php
include "db.php";
$orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY orderid DESC");
$paid = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS n, SUM(total) AS s FROM orders WHERE status = 'PAID'"));
$title = "Захиалгууд";
include "top.php";
?>
<h1>Захиалгууд</h1>
<p>Төлөгдсөн: <?= $paid["n"] ?> захиалга, нийт <?= money($paid["s"] ?? 0) ?></p>
<table>
    <tr><th>#</th><th>Бараа</th><th>Дүн</th><th>Төлөв</th><th>Огноо</th><th></th></tr>
    <?php while ($o = mysqli_fetch_assoc($orders)) {
        $items = mysqli_query($conn, "SELECT p.name, i.qty FROM order_item i JOIN product p ON p.productid = i.productid WHERE i.orderid = $o[orderid]");
    ?>
    <tr>
        <td><?= $o["orderid"] ?></td>
        <td>
            <?php while ($i = mysqli_fetch_assoc($items)) { ?>
                <?= htmlspecialchars($i["name"]) ?>, <?= $i["qty"] ?> ш<br>
            <?php } ?>
        </td>
        <td><?= money($o["total"]) ?></td>
        <td class="status <?= $o["status"] ?>"><?= $o["status"] ?></td>
        <td><?= $o["created"] ?></td>
        <td><a href="pay.php?id=<?= $o["orderid"] ?>">Харах</a></td>
    </tr>
    <?php } ?>
</table>
<?php include "bottom.php"; ?>
