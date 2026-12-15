<div class="page-head">
    <h1>Номын удирдлага</h1>
    <a class="btn" href="<?= App::url('book_form') ?>">Шинэ ном нэмэх</a>
</div>
<section class="card">
    <table>
        <tr><th>Номын нэр</th><th>Зохиогч</th><th>Ангилал</th><th>ISBN</th><th>Боломжтой / Нийт</th><th></th></tr>
        <?php foreach ($books as $b): ?>
            <tr>
                <td><a href="<?= App::url('book', ['id' => $b['book_id']]) ?>"><?= e($b['title']) ?></a></td>
                <td><?= e($b['authors']) ?></td>
                <td><?= e($b['category']) ?></td>
                <td><?= e($b['isbn']) ?></td>
                <td><?= (int)$b['available'] ?> / <?= (int)$b['total'] ?></td>
                <td class="actions">
                    <a class="btn btn-small btn-light" href="<?= App::url('book_form', ['id' => $b['book_id']]) ?>">Засах</a>
                    <form method="post" action="<?= App::url('book_delete') ?>" onsubmit="return confirm('Энэ номыг устгах уу?')">
                        <?= Csrf::field() ?>
                        <input type="hidden" name="book_id" value="<?= (int)$b['book_id'] ?>">
                        <button type="submit" class="btn btn-small btn-danger">Устгах</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</section>

<section class="acct-block cats" id="categories">
    <h2>Ангилал <span class="count"><?= count($categories) ?></span></h2>
    <form method="post" action="<?= App::url('category_save') ?>" class="cat-add js-validate" novalidate>
        <?= Csrf::field() ?>
        <label>Шинэ ангилал
            <input name="name" required minlength="2" maxlength="60" placeholder="Жишээ: Түүх, намтар">
        </label>
        <button type="submit" class="btn">Нэмэх</button>
    </form>
    <ul class="cat-list">
        <?php foreach ($categories as $c): ?>
            <li>
                <form method="post" action="<?= App::url('category_save') ?>" class="cat-edit">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="category_id" value="<?= (int)$c['category_id'] ?>">
                    <input name="name" value="<?= e($c['name']) ?>" required minlength="2" maxlength="60" aria-label="Ангиллын нэр">
                    <button type="submit" class="btn btn-small btn-quiet">Хадгалах</button>
                </form>
                <span class="cat-count"><?= (int)$c['books'] ?> ном</span>
                <?php if ((int)$c['books'] === 0): ?>
                    <form method="post" action="<?= App::url('category_delete') ?>" onsubmit="return confirm('Энэ ангиллыг устгах уу?')">
                        <?= Csrf::field() ?>
                        <input type="hidden" name="category_id" value="<?= (int)$c['category_id'] ?>">
                        <button type="submit" class="btn btn-small btn-danger">Устгах</button>
                    </form>
                <?php else: ?>
                    <button type="button" class="btn btn-small btn-danger" disabled title="Энэ ангилалд ном байгаа тул устгах боломжгүй">Устгах</button>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
