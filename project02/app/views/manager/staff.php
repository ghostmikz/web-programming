<h1>Ажилтнууд</h1>
<div class="two-col">
    <section class="card">
        <h2>Бүртгэлтэй ажилтнууд</h2>
        <table>
            <tr><th>Нэр</th><th>И-мэйл</th><th>Эрх</th><th></th></tr>
            <?php foreach ($staff as $s): ?>
                <tr>
                    <td><?= e($s['full_name']) ?></td>
                    <td><?= e($s['email']) ?></td>
                    <td><?= $s['role'] === 'manager' ? 'Менежер' : 'Ажилтан' ?></td>
                    <td>
                        <?php if ((int)$s['staff_id'] !== (int)$me['id']): ?>
                            <form method="post" action="<?= App::url('staff') ?>" onsubmit="return confirm('Устгах уу?')">
                                <?= Csrf::field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="staff_id" value="<?= (int)$s['staff_id'] ?>">
                                <button type="submit" class="btn btn-small btn-danger">Устгах</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </section>
    <section class="card">
        <h2>Ажилтан нэмэх</h2>
        <form method="post" action="<?= App::url('staff') ?>" class="form js-validate" novalidate>
            <?= Csrf::field() ?>
            <label>Овог нэр
                <input name="full_name" value="<?= e($old['full_name'] ?? '') ?>" required maxlength="100">
                <?= field_error($errors, 'full_name') ?>
            </label>
            <label>И-мэйл
                <input name="email" type="email" value="<?= e($old['email'] ?? '') ?>" required data-rule="email">
                <?= field_error($errors, 'email') ?>
            </label>
            <label>Эрх
                <select name="role">
                    <option value="worker">Номын сангийн ажилтан</option>
                    <option value="manager" <?= ($old['role'] ?? '') === 'manager' ? 'selected' : '' ?>>Менежер</option>
                </select>
                <?= field_error($errors, 'role') ?>
            </label>
            <label>Нууц үг
                <input name="password" type="password" required minlength="8" data-rule="password" autocomplete="new-password">
                <?= field_error($errors, 'password') ?>
            </label>
            <label>Нууц үг давтах
                <input name="password2" type="password" required data-rule="same:password" autocomplete="new-password">
                <?= field_error($errors, 'password2') ?>
            </label>
            <button type="submit" class="btn">Нэмэх</button>
        </form>
    </section>
</div>
