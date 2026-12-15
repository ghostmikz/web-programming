<?php
include "common.php";

if (!isset($_SESSION["manager"])) {
    echo "Эхлээд нэвтэрнэ үү";
    exit;
}

$name = trim($_POST["name"] ?? "");
$price = trim($_POST["price"] ?? "");
$quantity = trim($_POST["quantity"] ?? "");
$description = trim($_POST["description"] ?? "");

if ($name == "" || $price == "" || $quantity == "" || $description == "") {
    echo "Бүх талбарыг бөглөнө үү";
} else if (!is_numeric($price) || $price <= 0) {
    echo "Үнэ 0-ээс их тоо байна";
} else if (!ctype_digit($quantity) || $quantity == 0) {
    echo "Тоо ширхэг 0-ээс их бүхэл тоо байна";
} else {
    $lock = lock_file("goods.xml");
    $xml = load_xml("goods.xml", "goods");
    $number = next_id($xml, "item/number");
    $item = $xml->addChild("item");
    $item->number = $number;
    $item->name = $name;
    $item->price = $price;
    $item->available = $quantity;
    $item->description = $description;
    $item->hold = 0;
    $item->sold = 0;
    save_xml($xml, "goods.xml");
    echo "Бараа бүртгэгдлээ. Барааны дугаар: $number";
}
