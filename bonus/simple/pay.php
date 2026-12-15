<?php
include "db.php";
include "qpay.php";

$id = (int)($_GET["id"] ?? 0);
$stmt = mysqli_prepare($conn, "SELECT * FROM simple_orders WHERE orderid = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$order = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$order) {
    die("Захиалга олдсонгүй");
}
$urls = $_SESSION["qpay_urls"][$id] ?? [];
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <title>Төлбөр төлөх</title>
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="qpay.css">
</head>
<body>
    <?php include "../../header.php"; ?>
    <div class="content qpay">
    <?php include "menu.php"; ?>
    <h3>Захиалга #<?= $order["orderid"] ?>: <?= htmlspecialchars($order["product"]) ?>, <?= $order["amount"] ?>₮</h3>

    <?php if ($order["status"] == "PAID") { ?>
        <p class="paid">Төлбөр төлөгдсөн</p>
    <?php } else { ?>
        <p>QR кодыг банкны аппаар уншуулна уу.</p>
        <img class="qr" src="data:image/png;base64,<?= $order["qr_image"] ?>" alt="QPay QR">
        <p><a href="<?= htmlspecialchars($order["short_url"]) ?>" target="_blank">QPay холбоос</a></p>

        <?php if ($urls) { ?>
        <div class="banks">
            <?php foreach ($urls as $u) { ?>
            <a href="<?= htmlspecialchars($u["link"]) ?>" title="<?= htmlspecialchars($u["description"]) ?>">
                <img src="<?= htmlspecialchars($u["logo"]) ?>" alt="<?= htmlspecialchars($u["name"]) ?>">
            </a>
            <?php } ?>
        </div>
        <?php } ?>

        <form action="check.php" method="post">
            <input type="hidden" name="id" value="<?= $order["orderid"] ?>">
            <input type="submit" value="Төлбөр шалгах">
        </form>
        <?php if (isset($_GET["unpaid"])) { ?>
            <p class="msg">Төлбөр хараахан төлөгдөөгүй байна.</p>
        <?php } ?>
    <?php } ?>
    </div>
</body>
</html>
