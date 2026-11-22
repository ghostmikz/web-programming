<?php
include "auth.php";
isLogin();
include "db.php";
include "cache.php";
$petid = (int) ($_GET["petid"] ?? 0);

$stmt = mysqli_prepare($conn, "DELETE FROM pet WHERE petid = ?");
mysqli_stmt_bind_param($stmt, "i", $petid);
mysqli_stmt_execute($stmt);
flush_pet_cache($cache);
header("Location: goodlist.php");
