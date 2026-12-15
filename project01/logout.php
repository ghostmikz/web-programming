<?php
include "common.php";

$customer = $_SESSION["customer"] ?? "";
$manager = $_SESSION["manager"] ?? "";

if (!empty($_SESSION["cart"])) {
    cancel_cart();
}
session_destroy();

if ($customer != "") {
    echo "BuyOnline-аар үйлчлүүлсэнд баярлалаа. Таны хэрэглэгчийн ID: $customer";
} else if ($manager != "") {
    echo "BuyOnline-г ашигласанд баярлалаа. Таны менежерийн ID: $manager";
} else {
    echo "Та нэвтрээгүй байна";
}
