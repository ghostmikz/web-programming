<?php
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function money(int $amount): string
{
    return number_format($amount, 0, '.', ',') . '₮';
}

function order_no(int $id): string
{
    return 'R' . str_pad((string)$id, 6, '0', STR_PAD_LEFT);
}

function fmt_date(?string $date): string
{
    return $date ? date('Y-m-d H:i', strtotime($date)) : '-';
}

function field_error(array $errors, string $field): string
{
    return isset($errors[$field]) ? '<small class="error-text" title="' . e($errors[$field]) . '">' . e($errors[$field]) . '</small>' : '';
}

function status_label(string $status): string
{
    $labels = [
        'active' => 'Хүлээгдэж буй',
        'picked_up' => 'Авсан',
        'expired' => 'Хугацаа дууссан',
        'cancelled' => 'Цуцалсан',
        'pending' => 'Хүлээгдэж буй',
        'approved' => 'Зөвшөөрсөн',
        'rejected' => 'Татгалзсан',
        'available' => 'Боломжтой',
        'reserved' => 'Захиалгатай',
        'rented' => 'Түрээслэгдсэн',
    ];
    return '<span class="badge badge-' . e($status) . '">' . e($labels[$status] ?? $status) . '</span>';
}

function cover_url(?string $cover): ?string
{
    return Cover::url($cover);
}

function days_left(string $due): string
{
    $diff = strtotime($due) - time();
    $days = (int)ceil(abs($diff) / 86400);
    if ($diff < 0) {
        return $days . ' хоног хэтэрсэн';
    }
    if ($diff < 86400) {
        return 'Өнөөдөр буцаана';
    }
    return $days . ' хоног үлдсэн';
}

function loan_progress(string $from, string $due): int
{
    $total = max(1, strtotime($due) - strtotime($from));
    return (int)max(0, min(100, round((time() - strtotime($from)) / $total * 100)));
}

function until_label(string $date): string
{
    $ts = strtotime($date);
    $day = date('Y-m-d', $ts) === date('Y-m-d') ? 'Өнөөдөр' : (date('Y-m-d', $ts) === date('Y-m-d', strtotime('+1 day')) ? 'Маргааш' : date('m/d', $ts));
    return $day . ' ' . date('H:i', $ts) . ' хүртэл';
}
