<div class="auth-split">
<section class="auth-form">
    <div class="tabs" data-tabs>
        <span class="tabs-pill" aria-hidden="true"></span>
        <a href="<?= App::url('login') ?>" data-as="member" data-title="Гишүүний нэвтрэлт" class="<?= $as === 'member' ? 'active' : '' ?>">Гишүүн</a>
        <a href="<?= App::url('login', ['as' => 'staff']) ?>" data-as="staff" data-title="Ажилтны нэвтрэлт" class="<?= $as === 'staff' ? 'active' : '' ?>">Ажилтан / Менежер</a>
    </div>
    <h1 class="swap-area" id="login-title"><?= $as === 'staff' ? 'Ажилтны нэвтрэлт' : 'Гишүүний нэвтрэлт' ?></h1>
    <?php if ($error): ?>
        <div class="flash flash-error"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="post" action="<?= App::url('login') ?>" class="form js-validate" novalidate>
        <?= Csrf::field() ?>
        <input type="hidden" name="as" value="<?= $as ?>">
        <label>И-мэйл
            <input name="email" type="email" value="<?= e($email) ?>" required maxlength="120" data-rule="email" autocomplete="username">
        </label>
        <label>Нууц үг
            <input name="password" type="password" required autocomplete="current-password">
        </label>
        <button type="submit" class="btn">Нэвтрэх</button>
        <p class="muted small member-only<?= $as === 'staff' ? ' is-off' : '' ?>">Шинэ хэрэглэгч үү? <a href="<?= App::url('register') ?>">Бүртгүүлэх</a></p>
    </form>
</section>
<figure class="auth-photo">
    <img src="Client/wwwroot/img/books-1150.jpg" srcset="Client/wwwroot/img/books-760.jpg 760w, Client/wwwroot/img/books-1150.jpg 1150w" sizes="(max-width: 860px) 100vw, 45vw" width="1150" height="1642" alt="Овоолсон номнууд" data-source="commons" data-subject="books">
</figure>
</div>
