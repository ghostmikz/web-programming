<?php
include "db.php";

$action = $_POST["action"] ?? "";
$id = (int)($_POST["productid"] ?? 0);
$qty = (int)($_POST["qty"] ?? 0);

if ($action == "add") {
    $_SESSION["cart"][$id] = ($_SESSION["cart"][$id] ?? 0) + $qty;
    header("Location: shop.php");
    exit;
}
if ($action == "update" && $qty > 0) {
    $_SESSION["cart"][$id] = $qty;
    header("Location: cart.php");
    exit;
}
if ($action == "update" || $action == "remove") {
    unset($_SESSION["cart"][$id]);
    header("Location: cart.php");
    exit;
}

$error = $_GET["error"] ?? "";
$total = 0;
$title = "Сагс";
include "top.php";
?>
<h1>Сагс</h1>
<?php if ($error == "stock") { ?>
    <p class="msg">Үлдэгдэл хүрэлцэхгүй байна. Тоогоо багасгана уу.</p>
<?php } elseif ($error == "qpay") { ?>
    <p class="msg">QPay нэхэмжлэх үүсгэж чадсангүй. Дахин оролдоно уу.</p>
<?php } ?>

<?php if (count($_SESSION["cart"]) == 0) { ?>
    <p>Сагс хоосон байна. <a href="shop.php">Бараа сонгох</a></p>
<?php } else { ?>
<table>
    <tr><th>Бараа</th><th>Үнэ</th><th>Тоо</th><th>Дүн</th><th></th></tr>
    <?php foreach ($_SESSION["cart"] as $id => $qty) {
        $p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM product WHERE productid = $id"));
        $total += $p["price"] * $qty;
    ?>
    <tr>
        <td><?= htmlspecialchars($p["name"]) ?></td>
        <td><?= money($p["price"]) ?></td>
        <td>
            <form action="cart.php" method="post">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="productid" value="<?= $id ?>">
                <input type="number" name="qty" value="<?= $qty ?>" min="0" max="<?= $p["stock"] ?>" onchange="this.form.submit()">
            </form>
        </td>
        <td><?= money($p["price"] * $qty) ?></td>
        <td>
            <form action="cart.php" method="post">
                <input type="hidden" name="action" value="remove">
                <input type="hidden" name="productid" value="<?= $id ?>">
                <input type="submit" value="Устгах" class="link">
            </form>
        </td>
    </tr>
    <?php } ?>
    <tr><th colspan="3">Нийт</th><th colspan="2"><?= money($total) ?></th></tr>
</table>
<form action="checkout.php" method="post">
    <input type="submit" value="Захиалах" class="btn">
</form>
<?php } ?>
<?php include "bottom.php"; ?>
