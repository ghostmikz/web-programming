<?php
date_default_timezone_set('Asia/Ulaanbaatar');

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/Framework/helpers.php';

spl_autoload_register(function ($class) {
    foreach (['Framework', 'Server/Controllers', 'BusinessLogic'] as $dir) {
        $file = __DIR__ . "/$dir/$class.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

App::$config = require __DIR__ . '/config.php';
if (is_file(__DIR__ . '/config.local.php')) {
    App::$config = array_replace_recursive(App::$config, require __DIR__ . '/config.local.php');
}

set_exception_handler(function (Throwable $e) {
    error_log((string)$e);
    http_response_code(500);
    echo '<!DOCTYPE html><meta charset="utf-8"><title>Алдаа</title>'
        . '<p style="font-family:Arial;padding:40px">Системийн алдаа гарлаа. Өгөгдлийн сан ажиллаж байгаа эсэхийг шалгана уу.</p>';
});

header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');

Reservation::expireOld();

$routes = [
    'home' => ['HomeController', 'index'],
    'search' => ['HomeController', 'search'],
    'book' => ['HomeController', 'book'],
    'register' => ['AuthController', 'register'],
    'verify' => ['AuthController', 'verify'],
    'login' => ['AuthController', 'login'],
    'logout' => ['AuthController', 'logout'],
    'account' => ['MemberController', 'account'],
    'reserve' => ['MemberController', 'reserve'],
    'cancel' => ['MemberController', 'cancel'],
    'extend' => ['MemberController', 'extend'],
    'desk' => ['StaffController', 'desk'],
    'issue' => ['StaffController', 'issue'],
    'return' => ['StaffController', 'returnBook'],
    'topup' => ['StaffController', 'topup'],
    'requests' => ['StaffController', 'requests'],
    'decide' => ['StaffController', 'decide'],
    'books' => ['ManagerController', 'books'],
    'book_form' => ['ManagerController', 'form'],
    'book_save' => ['ManagerController', 'save'],
    'book_delete' => ['ManagerController', 'delete'],
    'category_save' => ['ManagerController', 'categorySave'],
    'category_delete' => ['ManagerController', 'categoryDelete'],
    'staff' => ['ManagerController', 'staff'],
    'notify' => ['NotifyController', 'stream'],
];

$route = $_GET['r'] ?? 'home';
if (!isset($routes[$route])) {
    http_response_code(404);
    $route = 'home';
}
[$controller, $action] = $routes[$route];
(new $controller())->$action();
