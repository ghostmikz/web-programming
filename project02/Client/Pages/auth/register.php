<div class="auth-split">
<section class="auth-form">
    <h1>Гишүүнээр бүртгүүлэх</h1>
    <p class="muted">Бүртгэлээ и-мэйлээр баталгаажуулсны дараа виртуал дансанд <?= money(App::rule('signup_bonus')) ?> цэнэглэгдэнэ.</p>
    <form method="post" action="<?= App::url('register') ?>" class="form js-validate" novalidate>
        <?= Csrf::field() ?>
        <div class="row">
            <label>Овог
                <input name="last_name" value="<?= e($old['last_name'] ?? '') ?>" required maxlength="50" data-rule="name">
                <?= field_error($errors, 'last_name') ?>
            </label>
            <label>Нэр
                <input name="first_name" value="<?= e($old['first_name'] ?? '') ?>" required maxlength="50" data-rule="name">
                <?= field_error($errors, 'first_name') ?>
            </label>
        </div>
        <div class="row">
            <label>Регистрийн дугаар
                <input name="register_no" value="<?= e($old['register_no'] ?? '') ?>" required maxlength="10" placeholder="УБ99010112" data-rule="regno">
                <?= field_error($errors, 'register_no') ?>
            </label>
            <label>Утасны дугаар
                <input name="phone" type="tel" value="<?= e($old['phone'] ?? '') ?>" required maxlength="8" placeholder="99112233" data-rule="phone">
                <?= field_error($errors, 'phone') ?>
            </label>
        </div>
        <label>И-мэйл
            <input name="email" type="email" value="<?= e($old['email'] ?? '') ?>" required maxlength="120" data-rule="email">
            <?= field_error($errors, 'email') ?>
        </label>
        <label>Гэрийн хаяг
            <textarea name="address" required minlength="5" maxlength="255" rows="2"><?= e($old['address'] ?? '') ?></textarea>
            <?= field_error($errors, 'address') ?>
        </label>
        <div class="row">
            <label>Нууц үг
                <input name="password" type="password" required minlength="8" data-rule="password" autocomplete="new-password">
                <?= field_error($errors, 'password') ?>
            </label>
            <label>Нууц үг давтах
                <input name="password2" type="password" required data-rule="same:password" autocomplete="new-password">
                <?= field_error($errors, 'password2') ?>
            </label>
        </div>
        <button type="submit" class="btn">Бүртгүүлэх</button>
        <p class="muted small">Бүртгэлтэй юу? <a href="<?= App::url('login') ?>">Нэвтрэх</a></p>
    </form>
</section>
<figure class="auth-photo">
    <img src="Client/wwwroot/img/books-1150.jpg" srcset="Client/wwwroot/img/books-760.jpg 760w, Client/wwwroot/img/books-1150.jpg 1150w" sizes="(max-width: 860px) 100vw, 45vw" width="1150" height="1642" alt="Овоолсон номнууд" data-source="commons" data-subject="books">
</figure>
</div>
