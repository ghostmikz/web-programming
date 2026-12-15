<?php if (!$books): ?>
    <p class="empty-note">Хайлтад тохирох ном олдсонгүй. Өөр үгээр эсвэл "Бүгд" талбараар хайж үзнэ үү.</p>
<?php else: ?>
    <div class="book-grid">
        <?php foreach ($books as $b): ?>
            <a class="book-card" href="<?= App::url('book', ['id' => $b['book_id']]) ?>">
                <?php require __DIR__ . '/_cover.php'; ?>
                <span class="book-meta">
                    <span class="book-title"><?= e($b['title']) ?></span>
                    <span class="book-author"><?= e($b['authors']) ?></span>
                    <span class="book-avail <?= $b['available'] > 0 ? 'is-in' : 'is-out' ?>"><?= $b['available'] > 0 ? (int)$b['available'] . ' хувь байна' : 'Бүгд гарсан' ?></span>
                </span>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
