<?php
include "db.php";
include "qpay.php";

$id = (int)($_POST["id"] ?? 0);
$order = check_payment($conn, $id);
if ($order && $order["status"] == "NEW") {
    qpay_request("DELETE", "/invoice/" . $order["invoice_id"]);
    cancel_order($conn, $id);
}
header("Location: pay.php?id=$id");
