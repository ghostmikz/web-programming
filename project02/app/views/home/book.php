<a class="back" href="<?= App::url('home') ?>">Каталог руу буцах</a>
<article class="book-detail">
    <div class="book-detail-cover">
        <?php $b = $book; require __DIR__ . '/_cover.php'; ?>
    </div>
    <div class="book-detail-body">
        <p class="eyebrow"><?= e($book['category']) ?></p>
        <h1><?= e($book['title']) ?></h1>
        <p class="byline"><?= e($book['authors']) ?></p>
        <p class="description"><?= nl2br(e($book['description'])) ?></p>

        <div class="reserve-box">
            <p class="avail-big <?= $book['available'] > 0 ? 'is-in' : 'is-out' ?>">
                <?= $book['available'] > 0 ? (int)$book['available'] . ' / ' . (int)$book['total'] . ' хувь байна' : 'Одоогоор бүх хувь гарсан' ?>
            </p>
            <?php if ($member): ?>
                <?php if ($book['available'] > 0): ?>
                    <form method="post" action="<?= App::url('reserve') ?>">
                        <?= Csrf::field() ?>
                        <input type="hidden" name="book_id" value="<?= (int)$book['book_id'] ?>">
                        <button type="submit" class="btn btn-lg">Захиалах</button>
                    </form>
                    <p class="hint">Захиалга <?= App::rule('reservation_hours') ?> цаг хүчинтэй. Ном авахад <?= money(App::rule('rent_fee')) ?> хасагдана. Таны үлдэгдэл <strong><?= money((int)$member['balance']) ?></strong>.</p>
                <?php endif; ?>
            <?php elseif (!Auth::user()): ?>
                <a class="btn btn-lg" href="<?= App::url('login') ?>">Нэвтэрч захиалах</a>
                <p class="hint">Бүртгэлгүй бол <a href="<?= App::url('register') ?>">бүртгүүлээд</a> дансандаа <?= money(App::rule('signup_bonus')) ?> аваарай.</p>
            <?php endif; ?>
        </div>

        <dl class="facts">
            <div><dt>ISBN</dt><dd><?= e($book['isbn']) ?></dd></div>
            <div><dt>Хэвлэлийн газар</dt><dd><?= e($book['publisher']) ?></dd></div>
            <div><dt>Он</dt><dd><?= (int)$book['published_year'] ?></dd></div>
            <div><dt>Ангилал</dt><dd><?= e($book['category']) ?></dd></div>
        </dl>

        <?php if ($copies): ?>
            <h2>Хувиуд</h2>
            <table>
                <thead><tr><th>Баркод</th><th>Төлөв</th></tr></thead>
                <tbody>
                <?php foreach ($copies as $c): ?>
                    <tr><td class="mono"><?= e($c['barcode']) ?></td><td><?= status_label($c['status']) ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (Auth::isStaff('manager')): ?>
                <p><a class="btn btn-quiet" href="<?= App::url('book_form', ['id' => $book['book_id']]) ?>">Номыг засах</a></p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</article>
