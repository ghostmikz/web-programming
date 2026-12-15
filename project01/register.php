<?php
include "common.php";

$email = trim($_POST["email"] ?? "");
$firstname = trim($_POST["firstname"] ?? "");
$surname = trim($_POST["surname"] ?? "");
$password = $_POST["password"] ?? "";
$password2 = $_POST["password2"] ?? "";
$phone = trim($_POST["phone"] ?? "");

$lock = lock_file("customer.xml");
$xml = load_xml("customer.xml", "customers");

$used = false;
foreach ($xml->customer as $c) {
    if (strtolower($c->email) == strtolower($email)) {
        $used = true;
    }
}

if ($email == "" || $firstname == "" || $surname == "" || $password == "" || $password2 == "") {
    echo "Утаснаас бусад бүх талбарыг бөглөнө үү";
} else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Имэйл хаяг буруу байна";
} else if ($password != $password2) {
    echo "Хоёр нууц үг таарахгүй байна";
} else if ($phone != "" && !preg_match('/^(\(0\d\)\d{8}|0\d \d{8})$/', $phone)) {
    echo "Утасны дугаар (0d)dddddddd эсвэл 0d dddddddd хэлбэртэй байна";
} else if ($used) {
    echo "Энэ имэйл хаяг бүртгэлтэй байна";
} else {
    $id = next_id($xml, "customer/id");
    $customer = $xml->addChild("customer");
    $customer->id = $id;
    $customer->firstname = $firstname;
    $customer->surname = $surname;
    $customer->email = $email;
    $customer->password = password_hash($password, PASSWORD_DEFAULT);
    $customer->phone = $phone;
    save_xml($xml, "customer.xml");
    echo "Амжилттай бүртгэгдлээ. Таны хэрэглэгчийн ID: $id";
}
