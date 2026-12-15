<?php
function qpay_request($method, $path, $data = null) {
    $ch = curl_init("https://merchant-sandbox.qpay.mn/v2" . $path);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    if ($path == "/auth/token") {
        curl_setopt($ch, CURLOPT_USERPWD, "TEST_MERCHANT:123456");
    } else {
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Bearer " . qpay_token(), "Content-Type: application/json"]);
    }
    if ($data) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }
    $result = curl_exec($ch);
    return json_decode($result, true) ?? [];
}

function qpay_token() {
    if (isset($_SESSION["qpay_token"]) && $_SESSION["qpay_expires"] > time()) {
        return $_SESSION["qpay_token"];
    }
    $res = qpay_request("POST", "/auth/token");
    $_SESSION["qpay_token"] = $res["access_token"] ?? "";
    $_SESSION["qpay_expires"] = $res["expires_in"] ?? 0;
    return $_SESSION["qpay_token"];
}

function check_payment($conn, $id) {
    $order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM orders WHERE orderid = $id"));
    if ($order && $order["status"] == "NEW") {
        $res = qpay_request("POST", "/payment/check", [
            "object_type" => "INVOICE",
            "object_id" => $order["invoice_id"]
        ]);
        if (($res["count"] ?? 0) > 0) {
            mysqli_query($conn, "UPDATE orders SET status = 'PAID' WHERE orderid = $id");
            $order["status"] = "PAID";
        }
    }
    return $order;
}
