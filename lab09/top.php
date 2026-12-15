<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if (isset($refresh)) { ?>
    <meta http-equiv="refresh" content="5">
    <?php } ?>
    <title><?= $title ?></title>
    <link rel="stylesheet" href="shop.css">
</head>
<body>
<div class="bar">
    <div class="wrap bar-in">
        <div class="left">
            <a href="shop.php" class="logo">Бичиг хэргийн дэлгүүр</a>
            <?php include "../header.php"; ?>
        </div>
        <?php $page = basename($_SERVER["PHP_SELF"]); ?>
        <div class="nav">
            <a href="shop.php" class="<?= $page == "shop.php" ? "on" : "" ?>">Дэлгүүр</a>
            <a href="cart.php" class="<?= $page == "cart.php" ? "on" : "" ?>">Сагс (<?= array_sum($_SESSION["cart"]) ?>)</a>
            <a href="orders.php" class="<?= $page == "orders.php" ? "on" : "" ?>">Захиалгууд</a>
        </div>
    </div>
</div>
<div class="wrap main">
