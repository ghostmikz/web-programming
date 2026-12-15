<?php
$pickup = array_filter($history, fn($h) => $h['status'] === 'active');
$onLoan = array_filter($history, fn($h) => $h['rental_id'] && !$h['returned_at']);
$past = array_filter($history, fn($h) => !in_array($h, $pickup, true) && !in_array($h, $onLoan, true));
usort($past, fn($a, $b) => strcmp($b['created_at'], $a['created_at']));
$typeNames = ['bonus' => 'Бүртгэлийн урамшуулал', 'rent' => 'Түрээс', 'fine' => 'Хоцролтын торгууль', 'topup' => 'Цэнэглэлт'];
$lateFee = App::rule('late_fee_per_day');

function outcome(array $h, int $lateFee): array
{
    if ($h['returned_at']) {
        $late = Reservation::lateDays($h['due_at'], $h['returned_at']);
        return $late
            ? ['bad', $late . ' хоног хоцорч буцаасан · ' . money((int)$h['fine'])]
            : ['ok', 'Хугацаандаа буцаасан'];
    }
    return $h['status'] === 'expired' ? ['bad', 'Аваагүй тул цуцлагдсан'] : ['muted', 'Та цуцалсан'];
}
?>
<h1 class="acct-hello">Сайн байна уу, <?= e($member['first_name']) ?></h1>
<div class="acct">
    <div class="acct-main">

        <section class="acct-block">
            <h2>Авах захиалга <span class="count"><?= count($pickup) ?></span></h2>
            <?php if (!$pickup): ?>
                <p class="acct-empty">Авах захиалга алга. <a href="<?= App::url('home') ?>">Каталогоос ном сонгох</a></p>
            <?php endif; ?>
            <?php foreach ($pickup as $h): $b = $h; ?>
                <article class="loan">
                    <a class="loan-cover" href="<?= App::url('book', ['id' => $h['book_id']]) ?>"><?php require __DIR__ . '/../home/_cover.php'; ?></a>
                    <div class="loan-body">
                        <a class="loan-title" href="<?= App::url('book', ['id' => $h['book_id']]) ?>"><?= e($h['title']) ?></a>
                        <span class="loan-author"><?= e($h['authors']) ?></span>
                        <span class="loan-when"><?= until_label($h['expires_at']) ?> номын сангаас авна</span>
                    </div>
                    <div class="ticket">
                        <span class="ticket-label">Захиалгын дугаар</span>
                        <span class="ticket-no"><?= order_no($h['reservation_id']) ?></span>
                        <form method="post" action="<?= App::url('cancel') ?>" onsubmit="return confirm('Захиалгыг цуцлах уу?')">
                            <?= Csrf::field() ?>
                            <input type="hidden" name="reservation_id" value="<?= (int)$h['reservation_id'] ?>">
                            <button type="submit" class="link-btn">Цуцлах</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>

        <section class="acct-block">
            <h2>Надад байгаа ном <span class="count"><?= count($onLoan) ?></span></h2>
            <?php if (!$onLoan): ?>
                <p class="acct-empty">Одоогоор түрээсэлж буй ном алга.</p>
            <?php endif; ?>
            <?php foreach ($onLoan as $h): $b = $h; $late = Reservation::lateDays($h['due_at']); ?>
                <article class="loan<?= $late ? ' is-late' : '' ?>">
                    <a class="loan-cover" href="<?= App::url('book', ['id' => $h['book_id']]) ?>"><?php require __DIR__ . '/../home/_cover.php'; ?></a>
                    <div class="loan-body">
                        <a class="loan-title" href="<?= App::url('book', ['id' => $h['book_id']]) ?>"><?= e($h['title']) ?></a>
                        <span class="loan-author"><?= e($h['authors']) ?></span>
                        <div class="due">
                            <div class="due-top">
                                <strong><?= days_left($h['due_at']) ?></strong>
                                <span><?= date('m/d', strtotime($h['due_at'])) ?>-нд буцаана</span>
                            </div>
                            <div class="due-bar"><i style="width: <?= loan_progress($h['rented_at'], $h['due_at']) ?>%"></i></div>
                            <?php if ($late): ?>
                                <span class="due-fine">Одоогийн торгууль <?= money($late * $lateFee) ?>. Аль болох хурдан буцаана уу.</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="loan-side">
                        <?php if ($h['ext_status']): ?>
                            <span class="ext-label">Сунгалт</span>
                            <?= status_label($h['ext_status']) ?>
                        <?php elseif (!$late): ?>
                            <details class="extend">
                                <summary class="btn btn-quiet btn-small">Хугацаа сунгах</summary>
                                <form method="post" action="<?= App::url('extend') ?>" class="extend-form js-validate" novalidate>
                                    <?= Csrf::field() ?>
                                    <input type="hidden" name="rental_id" value="<?= (int)$h['rental_id'] ?>">
                                    <label>Яагаад сунгах вэ?
                                        <input name="reason" required minlength="5" maxlength="255" placeholder="Жишээ: шалгалтад бэлдэж байна">
                                    </label>
                                    <button type="submit" class="btn btn-small">Хүсэлт илгээх</button>
                                    <small>Нэг удаа, +<?= App::rule('extension_days') ?> хоног. Ажилтан шийднэ.</small>
                                </form>
                            </details>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>

        <section class="acct-block">
            <h2>Түүх</h2>
            <?php if (!$past): ?>
                <p class="acct-empty">Түүх хоосон байна.</p>
            <?php else: ?>
                <ul class="history">
                    <?php foreach ($past as $h): [$tone, $text] = outcome($h, $lateFee); ?>
                        <li>
                            <span class="history-date"><?= date('Y.m.d', strtotime($h['created_at'])) ?></span>
                            <a href="<?= App::url('book', ['id' => $h['book_id']]) ?>"><?= e($h['title']) ?></a>
                            <span class="history-out tone-<?= $tone ?>"><?= e($text) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </div>

    <aside class="acct-side">
        <section class="wallet">
            <span class="wallet-label">Дансны үлдэгдэл</span>
            <strong class="wallet-amount<?= $member['balance'] < App::rule('rent_fee') ? ' is-low' : '' ?>" data-count="<?= (int)$member['balance'] ?>" data-suffix="₮"><?= money((int)$member['balance']) ?></strong>
            <?php if ($member['balance'] < App::rule('rent_fee')): ?>
                <p class="wallet-warn">Түрээсийн төлбөр <?= money(App::rule('rent_fee')) ?>-д хүрэлцэхгүй байна.</p>
            <?php endif; ?>
            <ul class="ledger">
                <?php foreach ($transactions as $t): ?>
                    <li>
                        <span><?= e($typeNames[$t['type']]) ?><small><?= date('Y.m.d', strtotime($t['created_at'])) ?></small></span>
                        <b class="<?= $t['amount'] < 0 ? 'neg' : 'pos' ?>"><?= ($t['amount'] > 0 ? '+' : '−') . money(abs((int)$t['amount'])) ?></b>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="profile">
            <h2>Миний мэдээлэл</h2>
            <dl>
                <dt>Овог нэр</dt><dd><?= e($member['last_name'] . ' ' . $member['first_name']) ?></dd>
                <dt>Регистр</dt><dd><?= e($member['register_no']) ?></dd>
                <dt>Утас</dt><dd><?= e($member['phone']) ?></dd>
                <dt>И-мэйл</dt><dd><?= e($member['email']) ?></dd>
                <dt>Хаяг</dt><dd><?= e($member['address']) ?></dd>
            </dl>
        </section>
    </aside>
</div>
