<?php
$conn = mysqli_connect("localhost", "root", "", "webprogramming") or die("Өгөгдлийн сантай холбогдож чадсангүй");
mysqli_set_charset($conn, "utf8mb4");

session_start();
if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

function money($n) {
    return number_format($n) . "₮";
}

function cancel_order($conn, $id) {
    mysqli_query($conn, "UPDATE orders SET status = 'CANCELED' WHERE orderid = $id AND status = 'NEW'");
    if (mysqli_affected_rows($conn) == 0) {
        return;
    }
    $items = mysqli_query($conn, "SELECT * FROM order_item WHERE orderid = $id");
    while ($i = mysqli_fetch_assoc($items)) {
        mysqli_query($conn, "UPDATE product SET stock = stock + $i[qty] WHERE productid = $i[productid]");
    }
}
