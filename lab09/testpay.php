<?php
include "db.php";

$id = (int)($_POST["id"] ?? 0);
mysqli_query($conn, "UPDATE orders SET status = 'PAID' WHERE orderid = $id AND status = 'NEW'");
header("Location: pay.php?id=$id");
