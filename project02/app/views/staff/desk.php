<?php
$pickup = array_filter($rows, fn($h) => $h['status'] === 'active');
$out = array_filter($rows, fn($h) => $h['status'] !== 'active');
$fee = App::rule('rent_fee');
$lateFee = App::rule('late_fee_per_day');
$topupPhone = preg_replace('/\D/', '', (string)($_GET['topup'] ?? ''));
?>
<div class="page-head">
    <h1>Ном олгох / буцааж авах</h1>
</div>

<form method="get" action="index.php" class="desk-search">
    <input type="hidden" name="r" value="desk">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Шүүх: захиалгын дугаар, утас, баркод, нэр эсвэл номын нэр" maxlength="30">
    <button type="submit" class="btn">Шүүх</button>
    <?php if ($q !== ''): ?>
        <a class="btn btn-quiet" href="<?= App::url('desk') ?>">Бүгдийг харах</a>
    <?php endif; ?>
</form>

<section class="topup" id="topup">
    <div class="topup-head">
        <h2>Данс цэнэглэх</h2>
        <p>Гишүүн бэлнээр төлсний дараа дансыг нь цэнэглэнэ.</p>
    </div>
    <form method="post" action="<?= App::url('topup') ?>" class="topup-form js-validate" novalidate>
        <?= Csrf::field() ?>
        <input type="hidden" name="q" value="<?= e($q) ?>">
        <label>Гишүүний утас
            <input name="phone" type="tel" value="<?= e($topupPhone) ?>" required maxlength="8" data-rule="phone" placeholder="99112233">
        </label>
        <label>Дүн (₮)
            <input name="amount" type="number" id="topup-amount" required min="1000" max="500000" step="500" placeholder="10000"<?= $topupPhone ? ' autofocus' : '' ?>>
        </label>
        <div class="chips">
            <?php foreach ([5000, 10000, 20000] as $amt): ?>
                <button type="button" class="chip" data-amount="<?= $amt ?>"><?= money($amt) ?></button>
            <?php endforeach; ?>
        </div>
        <button type="submit" class="btn">Цэнэглэх</button>
    </form>
</section>

<section class="acct-block">
    <h2>Авахаар хүлээж буй <span class="count"><?= count($pickup) ?></span></h2>
    <?php if (!$pickup): ?>
        <p class="acct-empty"><?= $q !== '' ? 'Шүүлтэд тохирох захиалга алга.' : 'Авахаар хүлээж буй захиалга алга.' ?></p>
    <?php endif; ?>
    <?php foreach ($pickup as $h): $b = $h; $low = $h['balance'] < $fee; ?>
        <article class="loan">
            <span class="loan-cover"><?php require __DIR__ . '/../home/_cover.php'; ?></span>
            <div class="loan-body">
                <span class="loan-title"><?= e($h['title']) ?></span>
                <span class="loan-author"><?= order_no($h['reservation_id']) ?> · <?= e($h['barcode']) ?></span>
                <span class="who-line"><strong><?= e($h['last_name'] . ' ' . $h['first_name']) ?></strong> · <?= e($h['phone']) ?> · <span class="<?= $low ? 'no' : '' ?>">үлдэгдэл <?= money((int)$h['balance']) ?></span></span>
            </div>
            <div class="loan-side">
                <span class="ext-label"><?= until_label($h['expires_at']) ?></span>
                <?php if ($low): ?>
                    <span class="no small">Үлдэгдэл хүрэлцэхгүй</span>
                    <a class="btn btn-small btn-quiet" href="<?= e(App::url('desk', ['topup' => $h['phone']])) ?>#topup">Данс цэнэглэх</a>
                <?php else: ?>
                    <form method="post" action="<?= App::url('issue') ?>">
                        <?= Csrf::field() ?>
                        <input type="hidden" name="reservation_id" value="<?= (int)$h['reservation_id'] ?>">
                        <input type="hidden" name="q" value="<?= e($q) ?>">
                        <button type="submit" class="btn btn-small">Олгох · <?= money($fee) ?></button>
                    </form>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
</section>

<section class="acct-block">
    <h2>Түрээсэлж буй <span class="count"><?= count($out) ?></span></h2>
    <?php if (!$out): ?>
        <p class="acct-empty"><?= $q !== '' ? 'Шүүлтэд тохирох түрээс алга.' : 'Түрээсэлж буй ном алга.' ?></p>
    <?php endif; ?>
    <?php foreach ($out as $h): $b = $h; $late = Reservation::lateDays($h['due_at']); ?>
        <article class="loan<?= $late ? ' is-late' : '' ?>">
            <span class="loan-cover"><?php require __DIR__ . '/../home/_cover.php'; ?></span>
            <div class="loan-body">
                <span class="loan-title"><?= e($h['title']) ?></span>
                <span class="loan-author"><?= order_no($h['reservation_id']) ?> · <?= e($h['barcode']) ?></span>
                <span class="who-line"><strong><?= e($h['last_name'] . ' ' . $h['first_name']) ?></strong> · <?= e($h['phone']) ?></span>
                <div class="due">
                    <div class="due-top">
                        <strong><?= days_left($h['due_at']) ?></strong>
                        <span><?= date('m/d', strtotime($h['due_at'])) ?>-нд буцаана</span>
                    </div>
                    <div class="due-bar"><i style="width: <?= loan_progress($h['rented_at'], $h['due_at']) ?>%"></i></div>
                </div>
            </div>
            <div class="loan-side">
                <?php if ($late): ?>
                    <span class="no small">Торгууль <?= money($late * $lateFee) ?></span>
                <?php endif; ?>
                <form method="post" action="<?= App::url('return') ?>" onsubmit="return confirm('Номыг буцааж авсан гэж тэмдэглэх үү?')">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="rental_id" value="<?= (int)$h['rental_id'] ?>">
                    <input type="hidden" name="q" value="<?= e($q) ?>">
                    <button type="submit" class="btn btn-small btn-quiet">Буцааж авах</button>
                </form>
            </div>
        </article>
    <?php endforeach; ?>
</section>
