<section class="catalog-head">
    <h1>Номын сангийн каталог</h1>
    <p class="lead">Хэвлэмэл номыг онлайнаар захиалаад 24 цагийн дотор номын сангаас авна. Түрээс 7 хоног, <?= money(App::rule('rent_fee')) ?>.</p>
    <form class="search" id="search-form" method="get" action="index.php" role="search">
        <input type="hidden" name="r" value="home">
        <input type="search" name="q" id="search-q" value="<?= e($q) ?>" placeholder="Номын нэр, зохиогч, агуулга эсвэл ISBN" maxlength="100" autocomplete="off" aria-label="Хайх үг">
        <select name="field" id="search-field" aria-label="Хайх талбар">
            <?php foreach (['all' => 'Бүх талбар', 'title' => 'Номын нэр', 'content' => 'Агуулга', 'author' => 'Зохиогч', 'isbn' => 'ISBN'] as $k => $label): ?>
                <option value="<?= $k ?>" <?= $field === $k ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Хайх</button>
    </form>
    <p class="result-line"><span id="search-count"><?= count($books) ?></span> ном <span class="dot-sep"></span> <span id="search-source" class="source"><?= e($source) ?></span></p>
</section>

<div id="results" data-url="<?= App::url('search') ?>">
    <?php require __DIR__ . '/_results.php'; ?>
</div>
