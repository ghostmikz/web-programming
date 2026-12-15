<?php
include "db.php";
$products = mysqli_query($conn, "SELECT * FROM product");
$title = "Дэлгүүр";
include "top.php";
?>
<h1>Бараа</h1>
<div class="grid">
    <?php while ($p = mysqli_fetch_assoc($products)) { ?>
    <div class="card">
        <h2><?= htmlspecialchars($p["name"]) ?></h2>
        <span class="price"><?= money($p["price"]) ?></span>
        <span class="meta">Үлдэгдэл: <?= $p["stock"] ?></span>
        <?php if ($p["stock"] > 0) { ?>
        <form action="cart.php" method="post" class="add">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="productid" value="<?= $p["productid"] ?>">
            <input type="number" name="qty" value="1" min="1" max="<?= $p["stock"] ?>">
            <input type="submit" value="Сагслах" class="btn">
        </form>
        <?php } else { ?>
        <input type="button" value="Дууссан" class="btn" disabled>
        <?php } ?>
    </div>
    <?php } ?>
</div>
<?php include "bottom.php"; ?>
