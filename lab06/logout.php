<?php
session_start();
session_destroy();
header("Location: badlogin.php");
