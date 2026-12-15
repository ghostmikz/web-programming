<?php
$user = Auth::user();
$route = $_GET['r'] ?? 'home';
$nav = [['home', 'Ном хайх']];
if (!$user) {
    $nav[] = ['register', 'Бүртгүүлэх'];
    $nav[] = ['login', 'Нэвтрэх'];
} elseif ($user['type'] === 'member') {
    $nav[] = ['account', 'Миний булан'];
} else {
    $nav[] = ['desk', 'Олгох / Буцаах'];
    $nav[] = ['requests', 'Сунгах хүсэлт'];
    if ($user['role'] === 'manager') {
        $nav[] = ['books', 'Номын удирдлага'];
        $nav[] = ['staff', 'Ажилтнууд'];
    }
}
$recent = $user ? Notification::recent($user) : [];
$roleNames = ['member' => 'Гишүүн', 'worker' => 'Ажилтан', 'manager' => 'Менежер'];
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>document.documentElement.classList.add("js")</script>
    <meta name="csrf" content="<?= Csrf::token() ?>">
    <title><?= e($title ?? 'Онлайн номын сан') ?> - Онлайн номын сан</title>
    <link rel="preload" href="Client/wwwroot/fonts/onest-cyrillic.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="Client/wwwroot/css/fonts.css?v=<?= filemtime(__DIR__ . '/../../wwwroot/css/fonts.css') ?>">
    <link rel="stylesheet" href="Client/wwwroot/css/style.css?v=<?= filemtime(__DIR__ . '/../../wwwroot/css/style.css') ?>">
</head>
<body<?= $user ? ' data-notify="' . e(App::url('notify')) . '"' : '' ?>>
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="<?= App::url('home') ?>">Онлайн номын сан</a>
        <?php include __DIR__ . '/../../../../header.php'; ?>
        <nav id="main-nav">
            <span class="nav-ink" aria-hidden="true"></span>
            <?php foreach ($nav as [$r, $label]): ?>
                <a href="<?= App::url($r) ?>" class="<?= $route === $r ? 'active' : '' ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
        <?php if ($user): ?>
            <div class="user-box">
                <div class="bell" id="bell">
                    <button type="button" id="bell-btn" aria-label="Мэдэгдэл">Мэдэгдэл <span id="bell-count" class="bell-count" hidden>0</span></button>
                    <div class="bell-list" id="bell-list">
                        <?php if (!$recent): ?>
                            <p class="muted empty-note">Мэдэгдэл алга.</p>
                        <?php endif; ?>
                        <?php foreach ($recent as $n): ?>
                            <a href="<?= e($n['link'] ?: '#') ?>"><span><?= e($n['message']) ?></span><small><?= fmt_date($n['created_at']) ?></small></a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <span class="who"><?= e($user['name']) ?> <small>(<?= e($roleNames[$user['role']]) ?>)</small></span>
                <form method="post" action="<?= App::url('logout') ?>">
                    <?= Csrf::field() ?>
                    <button type="submit" class="link-btn">Гарах</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</header>

<main class="container">
    <?php if ($flash): ?>
        <div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>
    <?php require $viewFile; ?>
</main>

<div id="toasts" class="toasts"></div>
<footer class="footer">
    <div class="footer-inner">
        <span>Онлайн номын сан</span>
        <span class="credits">Зураг: <a href="https://commons.wikimedia.org/wiki/File:Close-up_of_stacked_books._(51539890528).jpg">Nenad Stojkovic</a>, Wikimedia Commons, <a href="https://creativecommons.org/licenses/by/2.0/">CC BY 2.0</a> &middot; Номын хавтас: <a href="https://openlibrary.org">Open Library</a></span>
    </div>
</footer>
<script src="Client/wwwroot/js/app.js?v=<?= filemtime(__DIR__ . '/../../wwwroot/js/app.js') ?>"></script>
</body>
</html>
