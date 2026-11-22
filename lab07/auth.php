<?php
ini_set("session.cookie_httponly", "0");
session_start();

function isLogin()
{
    if (!isset($_SESSION["employeeid"])) {
        header("Location: goodlogin.php");
        exit;
    }
}
