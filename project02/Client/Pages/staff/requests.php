<h1>Хугацаа сунгах хүсэлтүүд</h1>
<section class="card">
    <h2>Шийдвэрлэх хүсэлт (<?= count($pending) ?>)</h2>
    <?php if (!$pending): ?>
        <p class="muted">Шинэ хүсэлт алга. Шинэ хүсэлт ирэхэд мэдэгдэл гарна.</p>
    <?php else: ?>
        <table>
            <tr><th>Гишүүн</th><th>Ном</th><th>Буцаах хугацаа</th><th>Шалтгаан</th><th>Илгээсэн</th><th>Шийдвэр</th></tr>
            <?php foreach ($pending as $x): ?>
                <tr>
                    <td><?= e($x['last_name'] . ' ' . $x['first_name']) ?><br><small class="muted"><?= e($x['phone']) ?></small></td>
                    <td><?= e($x['title']) ?><br><small class="muted"><?= e($x['barcode']) ?></small></td>
                    <td><?= fmt_date($x['due_at']) ?></td>
                    <td><?= e($x['reason']) ?></td>
                    <td><?= fmt_date($x['requested_at']) ?></td>
                    <td>
                        <form method="post" action="<?= App::url('decide') ?>" class="inline-form">
                            <?= Csrf::field() ?>
                            <input type="hidden" name="request_id" value="<?= (int)$x['request_id'] ?>">
                            <button type="submit" name="decision" value="approve" class="btn btn-small">Зөвшөөрөх (+<?= App::rule('extension_days') ?> хоног)</button>
                            <button type="submit" name="decision" value="reject" class="btn btn-small btn-danger">Татгалзах</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</section>

<section class="card">
    <h2>Сүүлд шийдвэрлэсэн</h2>
    <?php if (!$decided): ?>
        <p class="muted">Одоогоор байхгүй.</p>
    <?php else: ?>
        <table>
            <tr><th>Гишүүн</th><th>Ном</th><th>Шийдвэр</th><th>Шийдсэн</th><th>Ажилтан</th></tr>
            <?php foreach ($decided as $x): ?>
                <tr>
                    <td><?= e($x['last_name'] . ' ' . $x['first_name']) ?></td>
                    <td><?= e($x['title']) ?></td>
                    <td><?= status_label($x['status']) ?></td>
                    <td><?= fmt_date($x['decided_at']) ?></td>
                    <td><?= e($x['staff_name'] ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</section>
