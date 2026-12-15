<?php
include "check.php";

$id = (int)str_replace("ORDER", "", $_GET["order"] ?? "");
check_order($conn, $id);
echo "SUCCESS";
