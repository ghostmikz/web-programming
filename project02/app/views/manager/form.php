<p><a href="<?= App::url('books') ?>">&larr; Номын жагсаалт</a></p>
<section class="card narrow">
    <h1><?= $book['book_id'] ? 'Ном засах' : 'Шинэ ном нэмэх' ?></h1>
    <form method="post" action="<?= App::url('book_save') ?>" class="form js-validate" enctype="multipart/form-data" novalidate>
        <?= Csrf::field() ?>
        <input type="hidden" name="book_id" value="<?= (int)$book['book_id'] ?>">
        <label>Номын нэр
            <input name="title" value="<?= e($book['title']) ?>" required maxlength="200">
            <?= field_error($errors, 'title') ?>
        </label>
        <label>Зохиогч (олон бол таслалаар тусгаарлана)
            <input name="authors" value="<?= e($book['authors']) ?>" required maxlength="500">
            <?= field_error($errors, 'authors') ?>
        </label>
        <div class="row">
            <label>ISBN
                <input name="isbn" value="<?= e($book['isbn']) ?>" required maxlength="17" data-rule="isbn">
                <?= field_error($errors, 'isbn') ?>
            </label>
            <label>Ангилал
                <select name="category_id" required>
                    <option value="">-- Сонгох --</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= (int)$c['category_id'] ?>" <?= (int)$book['category_id'] === (int)$c['category_id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= field_error($errors, 'category_id') ?>
            </label>
        </div>
        <div class="row">
            <label>Хэвлэлийн газар
                <input name="publisher" value="<?= e($book['publisher']) ?>" required maxlength="100">
                <?= field_error($errors, 'publisher') ?>
            </label>
            <label>Хэвлэгдсэн он
                <input name="published_year" type="number" value="<?= e($book['published_year']) ?>" required min="1000" max="<?= date('Y') ?>">
                <?= field_error($errors, 'published_year') ?>
            </label>
            <label>Хувийн тоо
                <input name="copies" type="number" value="<?= (int)$book['copies'] ?>" required min="0" max="50">
                <?= field_error($errors, 'copies') ?>
            </label>
        </div>
        <label>Агуулга
            <textarea name="description" rows="5" required minlength="10" maxlength="5000"><?= e($book['description']) ?></textarea>
            <?= field_error($errors, 'description') ?>
        </label>
        <div class="cover-field">
            <div class="cover-preview" id="cover-preview">
                <?php if (cover_url($book['cover'] ?? null)): ?>
                    <img src="<?= e(cover_url($book['cover'])) ?>" alt="Одоогийн хавтас">
                <?php else: ?>
                    <span>Хавтасгүй</span>
                <?php endif; ?>
            </div>
            <label>Номын хавтас (JPG/PNG, 2MB хүртэл)
                <input name="cover" type="file" accept="image/jpeg,image/png" id="cover-input">
                <?= field_error($errors, 'cover') ?>
                <?php if (!empty($book['cover'])): ?>
                    <span class="check"><input type="checkbox" name="remove_cover" value="1"> Хавтсыг устгах</span>
                <?php endif; ?>
            </label>
        </div>
        <button type="submit" class="btn">Хадгалах</button>
    </form>
</section>
