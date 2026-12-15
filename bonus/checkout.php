<?php
include "db.php";
include "qpay.php";

if (count($_SESSION["cart"]) == 0) {
    header("Location: shop.php");
    exit;
}

$total = 0;
mysqli_begin_transaction($conn);
foreach ($_SESSION["cart"] as $id => $qty) {
    mysqli_query($conn, "UPDATE product SET stock = stock - $qty WHERE productid = $id AND stock >= $qty");
    if (mysqli_affected_rows($conn) == 0) {
        mysqli_rollback($conn);
        header("Location: cart.php?error=stock");
        exit;
    }
    $p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT price FROM product WHERE productid = $id"));
    $total += $p["price"] * $qty;
}
mysqli_query($conn, "INSERT INTO orders (total) VALUES ($total)");
$orderid = mysqli_insert_id($conn);
foreach ($_SESSION["cart"] as $id => $qty) {
    mysqli_query($conn, "INSERT INTO order_item (orderid, productid, qty) VALUES ($orderid, $id, $qty)");
}
mysqli_commit($conn);
$_SESSION["cart"] = [];

$invoice = qpay_request("POST", "/invoice", [
    "invoice_code" => "TEST_INVOICE",
    "sender_invoice_no" => "$orderid",
    "invoice_receiver_code" => "terminal",
    "invoice_description" => "Захиалга #$orderid",
    "amount" => $total,
    "callback_url" => "http://localhost/lab/bonus/callback.php?id=$orderid"
]);

if (!isset($invoice["invoice_id"])) {
    cancel_order($conn, $orderid);
    header("Location: cart.php?error=qpay");
    exit;
}

$banks = json_encode($invoice["urls"], JSON_UNESCAPED_UNICODE);
$stmt = mysqli_prepare($conn, "UPDATE orders SET invoice_id = ?, qr_image = ?, bank_urls = ? WHERE orderid = ?");
mysqli_stmt_bind_param($stmt, "sssi", $invoice["invoice_id"], $invoice["qr_image"], $banks, $orderid);
mysqli_stmt_execute($stmt);

header("Location: pay.php?id=$orderid");
