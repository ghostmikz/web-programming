<?php
include "db.php";
include "qpay.php";

$id = (int)($_GET["id"] ?? 0);
$order = check_payment($conn, $id);
if (!$order) {
    die("Захиалга олдсонгүй");
}
$items = mysqli_query($conn, "SELECT p.name, p.price, i.qty FROM order_item i JOIN product p ON p.productid = i.productid WHERE i.orderid = $id");

if ($order["status"] == "NEW") {
    $refresh = true;
}
$title = "Захиалга #$id";
include "top.php";
?>
<h1>Захиалга #<?= $id ?></h1>
<div class="pay">
    <div class="box">
        <table>
            <tr><th>Бараа</th><th>Тоо</th><th>Дүн</th></tr>
            <?php while ($i = mysqli_fetch_assoc($items)) { ?>
            <tr><td><?= htmlspecialchars($i["name"]) ?></td><td><?= $i["qty"] ?></td><td><?= money($i["price"] * $i["qty"]) ?></td></tr>
            <?php } ?>
            <tr><th colspan="2">Нийт</th><th><?= money($order["total"]) ?></th></tr>
        </table>
        <p class="status <?= $order["status"] ?>">
            <?php if ($order["status"] == "NEW") { ?>Төлбөр хүлээгдэж байна<?php } ?>
            <?php if ($order["status"] == "PAID") { ?>Төлбөр төлөгдсөн<?php } ?>
            <?php if ($order["status"] == "CANCELED") { ?>Цуцлагдсан<?php } ?>
        </p>
    </div>

    <?php if ($order["status"] == "NEW") { ?>
    <div class="box qr-box">
        <p>Банкны аппаар QR кодыг уншуулна уу.</p>
        <img src="data:image/png;base64,<?= $order["qr_image"] ?>" alt="QPay QR" class="qr">
        <p>Утсан дээрээ бол банкаа сонгоно уу.</p>
        <div class="banks">
            <?php foreach (json_decode($order["bank_urls"], true) as $b) { ?>
            <a href="<?= $b["link"] ?>">
                <img src="<?= $b["logo"] ?>" alt="">
                <span><?= $b["description"] ?></span>
            </a>
            <?php } ?>
        </div>
        <p class="meta">Хуудас 5 секунд тутам төлбөрийг шалгана.</p>
        <form action="cancel.php" method="post">
            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="submit" value="Цуцлах" class="btn grey">
        </form>
        <form action="testpay.php" method="post">
            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="submit" value="Тест төлбөр" class="btn grey">
        </form>
    </div>
    <?php } ?>
</div>
<?php include "bottom.php"; ?>
