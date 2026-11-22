<?php $src = cover_url($b['cover'] ?? null); ?>
<span class="cover<?= $src ? '' : ' cover-text tone-' . ((int)$b['book_id'] % 5) ?>">
    <?php if ($src): ?>
        <img src="<?= e($src) ?>" alt="<?= e($b['title']) ?> номын хавтас" loading="lazy" decoding="async">
    <?php else: ?>
        <span class="cover-title"><?= e($b['title']) ?></span>
        <span class="cover-author"><?= e($b['authors']) ?></span>
    <?php endif; ?>
</span>
