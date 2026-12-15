<?php
include "db.php";
include "qpay.php";

function check_order($conn, $id) {
    $stmt = mysqli_prepare($conn, "SELECT invoice_id FROM simple_orders WHERE orderid = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $order = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$order || $order["invoice_id"] == "") {
        return false;
    }

    $res = qpay_check_payment($order["invoice_id"]);
    $paid = false;
    foreach ($res["rows"] ?? [] as $row) {
        if ($row["payment_status"] == "PAID") {
            $paid = true;
        }
    }
    if ($paid) {
        $stmt = mysqli_prepare($conn, "UPDATE simple_orders SET status = 'PAID' WHERE orderid = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
    }
    return $paid;
}

if (basename($_SERVER["PHP_SELF"]) == "check.php") {
    $id = (int)($_POST["id"] ?? 0);
    if (check_order($conn, $id)) {
        header("Location: pay.php?id=$id");
    } else {
        header("Location: pay.php?id=$id&unpaid=1");
    }
}
