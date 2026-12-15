<?php
$active = array_filter($history, fn($h) => $h['status'] === 'active');
$renting = array_filter($history, fn($h) => $h['rental_id'] && !$h['returned_at']);
$typeNames = ['bonus' => 'Урамшуулал', 'rent' => 'Түрээсийн төлбөр', 'fine' => 'Хоцролтын торгууль'];
?>
<h1>Миний булан</h1>
<div class="stats">
    <div class="stat card"><span class="muted">Дансны үлдэгдэл</span><strong class="<?= $member['balance'] < 0 ? 'no' : '' ?>" data-count="<?= (int)$member['balance'] ?>" data-suffix="₮"><?= money((int)$member['balance']) ?></strong></div>
    <div class="stat card"><span class="muted">Хүлээгдэж буй захиалга</span><strong data-count="<?= count($active) ?>"><?= count($active) ?></strong></div>
    <div class="stat card"><span class="muted">Түрээсэлж буй ном</span><strong data-count="<?= count($renting) ?>"><?= count($renting) ?></strong></div>
</div>

<section class="card">
    <h2>Хүлээгдэж буй захиалга</h2>
    <?php if (!$active): ?>
        <p class="muted">Идэвхтэй захиалга алга. <a href="<?= App::url('home') ?>">Ном хайх</a></p>
    <?php else: ?>
        <p class="muted small">Номын санд очоод ажилтанд захиалгын дугаар эсвэл утасны дугаараа хэлнэ үү. Хугацаандаа аваагүй захиалга автоматаар цуцлагдана.</p>
        <table>
            <tr><th>Захиалгын №</th><th>Ном</th><th>Захиалсан</th><th>Авах эцсийн хугацаа</th><th></th></tr>
            <?php foreach ($active as $h): ?>
                <tr>
                    <td><strong><?= order_no($h['reservation_id']) ?></strong></td>
                    <td><a href="<?= App::url('book', ['id' => $h['book_id']]) ?>"><?= e($h['title']) ?></a></td>
                    <td><?= fmt_date($h['created_at']) ?></td>
                    <td><?= fmt_date($h['expires_at']) ?></td>
                    <td>
                        <form method="post" action="<?= App::url('cancel') ?>" onsubmit="return confirm('Захиалгыг цуцлах уу?')">
                            <?= Csrf::field() ?>
                            <input type="hidden" name="reservation_id" value="<?= (int)$h['reservation_id'] ?>">
                            <button type="submit" class="btn btn-small btn-light">Цуцлах</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</section>

<section class="card">
    <h2>Түрээсэлж буй ном</h2>
    <?php if (!$renting): ?>
        <p class="muted">Одоогоор түрээсэлж буй ном алга.</p>
    <?php else: ?>
        <table>
            <tr><th>Ном</th><th>Авсан</th><th>Буцаах хугацаа</th><th>Хугацаа сунгах</th></tr>
            <?php foreach ($renting as $h): $late = Reservation::lateDays($h['due_at']); ?>
                <tr>
                    <td><?= e($h['title']) ?></td>
                    <td><?= fmt_date($h['rented_at']) ?></td>
                    <td>
                        <?= fmt_date($h['due_at']) ?>
                        <?php if ($late): ?>
                            <br><span class="no small"><?= $late ?> хоног хоцорсон (<?= money($late * App::rule('late_fee_per_day')) ?> торгууль)</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($h['ext_status']): ?>
                            <?= status_label($h['ext_status']) ?>
                        <?php elseif ($late): ?>
                            <span class="muted small">Хугацаа хэтэрсэн</span>
                        <?php else: ?>
                            <form method="post" action="<?= App::url('extend') ?>" class="inline-form js-validate" novalidate>
                                <?= Csrf::field() ?>
                                <input type="hidden" name="rental_id" value="<?= (int)$h['rental_id'] ?>">
                                <input name="reason" placeholder="Шалтгаан" required minlength="5" maxlength="255">
                                <button type="submit" class="btn btn-small">Хүсэлт илгээх</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <p class="muted small">Нэг түрээсэд 1 удаа сунгах хүсэлт гаргана. Хоцорсон өдөр бүрт <?= money(App::rule('late_fee_per_day')) ?> торгууль ногдоно.</p>
    <?php endif; ?>
</section>

<section class="card">
    <h2>Захиалгын түүх</h2>
    <?php if (!$history): ?>
        <p class="muted">Түүх хоосон байна.</p>
    <?php else: ?>
        <table>
            <tr><th>№</th><th>Ном</th><th>Захиалсан</th><th>Төлөв</th><th>Буцаасан</th><th>Торгууль</th></tr>
            <?php foreach ($history as $h): ?>
                <tr>
                    <td><?= order_no($h['reservation_id']) ?></td>
                    <td><?= e($h['title']) ?></td>
                    <td><?= fmt_date($h['created_at']) ?></td>
                    <td><?= $h['returned_at'] ? '<span class="badge badge-approved">Буцаасан</span>' : status_label($h['status']) ?></td>
                    <td><?= fmt_date($h['returned_at']) ?></td>
                    <td><?= $h['fine'] ? money((int)$h['fine']) : '-' ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</section>

<section class="card">
    <h2>Дансны гүйлгээ</h2>
    <table>
        <tr><th>Огноо</th><th>Төрөл</th><th>Дүн</th></tr>
        <?php foreach ($transactions as $t): ?>
            <tr>
                <td><?= fmt_date($t['created_at']) ?></td>
                <td><?= e($typeNames[$t['type']]) ?></td>
                <td class="<?= $t['amount'] < 0 ? 'no' : 'ok' ?>"><?= ($t['amount'] > 0 ? '+' : '') . money((int)$t['amount']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <dl class="facts small">
        <dt>Нэр</dt><dd><?= e($member['last_name'] . ' ' . $member['first_name']) ?></dd>
        <dt>Регистр</dt><dd><?= e($member['register_no']) ?></dd>
        <dt>Утас</dt><dd><?= e($member['phone']) ?></dd>
        <dt>И-мэйл</dt><dd><?= e($member['email']) ?></dd>
        <dt>Хаяг</dt><dd><?= e($member['address']) ?></dd>
    </dl>
</section>
