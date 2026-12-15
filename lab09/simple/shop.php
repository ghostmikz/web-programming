<?php
$products = [
    ["name" => "Ном", "price" => 100],
    ["name" => "Дэвтэр", "price" => 200],
    ["name" => "Үзэг", "price" => 50]
];
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <title>Дэлгүүр</title>
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="qpay.css">
</head>
<body>
    <?php include "../../header.php"; ?>
    <div class="content qpay">
    <?php include "menu.php"; ?>
    <h3>Бараа сонгох</h3>
    <table border="1">
        <tr><th>Бараа</th><th>Үнэ</th><th></th></tr>
        <?php foreach ($products as $p) { ?>
        <tr>
            <td><?= $p["name"] ?></td>
            <td><?= $p["price"] ?>₮</td>
            <td>
                <form action="create.php" method="post">
                    <input type="hidden" name="product" value="<?= $p["name"] ?>">
                    <input type="hidden" name="amount" value="<?= $p["price"] ?>">
                    <input type="submit" value="QPay-ээр төлөх">
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
    </div>
</body>
</html>
