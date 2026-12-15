<?php
include "db.php";
include "qpay.php";

$id = (int)($_GET["id"] ?? 0);
check_payment($conn, $id);
echo "SUCCESS";
