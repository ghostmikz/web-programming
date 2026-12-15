<?php
include "db.php";
include "qpay.php";

$product = $_POST["product"] ?? "";
$amount = (int)($_POST["amount"] ?? 0);
if ($product == "" || $amount <= 0) {
    header("Location: shop.php");
    exit;
}

$stmt = mysqli_prepare($conn, "INSERT INTO simple_orders (product, amount) VALUES (?, ?)");
mysqli_stmt_bind_param($stmt, "si", $product, $amount);
mysqli_stmt_execute($stmt);
$orderid = mysqli_insert_id($conn);

$invoice = qpay_create_invoice("ORDER$orderid", $product, $amount);
if (!isset($invoice["invoice_id"])) {
    die("Нэхэмжлэх үүсгэж чадсангүй: " . htmlspecialchars(json_encode($invoice)));
}

$stmt = mysqli_prepare($conn, "UPDATE simple_orders SET invoice_id = ?, qr_image = ?, short_url = ? WHERE orderid = ?");
mysqli_stmt_bind_param($stmt, "sssi", $invoice["invoice_id"], $invoice["qr_image"], $invoice["qPay_shortUrl"], $orderid);
mysqli_stmt_execute($stmt);
$_SESSION["qpay_urls"][$orderid] = $invoice["urls"];

header("Location: pay.php?id=$orderid");
