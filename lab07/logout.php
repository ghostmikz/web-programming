<?php
session_start();
session_destroy();
header("Location: goodlogin.php");
