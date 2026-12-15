<?php
define("QPAY_URL", "https://merchant-sandbox.qpay.mn/v2");
define("QPAY_USER", "TEST_MERCHANT");
define("QPAY_PASS", "123456");
define("QPAY_INVOICE_CODE", "TEST_INVOICE");
define("QPAY_CALLBACK", "http://localhost/lab/bonus/simple/callback.php");

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function qpay_request($path, $data, $token) {
    $ch = curl_init(QPAY_URL . $path);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 20);
    if ($token == "") {
        curl_setopt($ch, CURLOPT_USERPWD, QPAY_USER . ":" . QPAY_PASS);
    } else {
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Bearer $token", "Content-Type: application/json"]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }
    $body = curl_exec($ch);
    if ($body === false) {
        die("QPay-тэй холбогдож чадсангүй: " . curl_error($ch));
    }
    return json_decode($body, true);
}

function qpay_token() {
    if (isset($_SESSION["qpay_token"]) && $_SESSION["qpay_expires"] > time() + 60) {
        return $_SESSION["qpay_token"];
    }
    $res = qpay_request("/auth/token", null, "");
    if (!isset($res["access_token"])) {
        die("Токен авч чадсангүй: " . json_encode($res));
    }
    $_SESSION["qpay_token"] = $res["access_token"];
    $_SESSION["qpay_expires"] = $res["expires_in"];
    return $res["access_token"];
}

function qpay_create_invoice($orderNo, $description, $amount) {
    return qpay_request("/invoice", [
        "invoice_code" => QPAY_INVOICE_CODE,
        "sender_invoice_no" => $orderNo,
        "invoice_receiver_code" => "terminal",
        "invoice_description" => $description,
        "amount" => $amount,
        "callback_url" => QPAY_CALLBACK . "?order=" . $orderNo
    ], qpay_token());
}

function qpay_check_payment($invoiceId) {
    return qpay_request("/payment/check", [
        "object_type" => "INVOICE",
        "object_id" => $invoiceId
    ], qpay_token());
}
