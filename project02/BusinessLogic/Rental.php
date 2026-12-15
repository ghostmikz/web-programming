<?php
class Rental
{
    public static function issue(int $reservationId, int $staffId): array
    {
        $db = App::db();
        $db->beginTransaction();
        $st = $db->prepare("SELECT r.*, m.balance, m.first_name, b.title FROM reservation r
            JOIN member m ON m.member_id = r.member_id
            JOIN book_copy bc ON bc.copy_id = r.copy_id JOIN book b ON b.book_id = bc.book_id
            WHERE r.reservation_id = ? AND r.status = 'active' FOR UPDATE");
        $st->execute([$reservationId]);
        $r = $st->fetch();
        if (!$r) {
            $db->rollBack();
            return [false, 'Идэвхтэй захиалга олдсонгүй.'];
        }
        $fee = App::rule('rent_fee');
        if ($r['balance'] < $fee) {
            $db->rollBack();
            return [false, 'Гишүүний дансны үлдэгдэл хүрэлцэхгүй байна.'];
        }
        $days = App::rule('rental_days');
        $db->prepare("INSERT INTO rental (reservation_id, issued_by, rented_at, due_at) VALUES (?, ?, NOW(), NOW() + INTERVAL $days DAY)")
            ->execute([$reservationId, $staffId]);
        $rentalId = (int)$db->lastInsertId();
        $db->prepare("UPDATE reservation SET status = 'picked_up' WHERE reservation_id = ?")->execute([$reservationId]);
        $db->prepare("UPDATE book_copy SET status = 'rented' WHERE copy_id = ?")->execute([$r['copy_id']]);
        Member::charge($r['member_id'], $fee, 'rent', $rentalId);
        Notification::toMember($r['member_id'], '"' . $r['title'] . '" номыг түрээслэлээ. Буцаах хугацаа: ' . date('Y-m-d', strtotime("+$days days")) . '. Данснаас ' . money($fee) . ' хасагдлаа.', App::url('account'));
        $db->commit();
        return [true, '"' . $r['title'] . '" номыг ' . $r['first_name'] . '-д олголоо. ' . money($fee) . ' хасагдлаа.'];
    }

    public static function returnBook(int $rentalId, int $staffId): array
    {
        $db = App::db();
        $db->beginTransaction();
        $st = $db->prepare("SELECT t.*, r.member_id, r.copy_id, b.title FROM rental t
            JOIN reservation r ON r.reservation_id = t.reservation_id
            JOIN book_copy bc ON bc.copy_id = r.copy_id JOIN book b ON b.book_id = bc.book_id
            WHERE t.rental_id = ? AND t.returned_at IS NULL FOR UPDATE");
        $st->execute([$rentalId]);
        $t = $st->fetch();
        if (!$t) {
            $db->rollBack();
            return [false, 'Буцаагдаагүй түрээс олдсонгүй.'];
        }
        $late = Reservation::lateDays($t['due_at']);
        $fine = $late * App::rule('late_fee_per_day');
        $db->prepare('UPDATE rental SET returned_at = NOW(), received_by = ?, fine = ? WHERE rental_id = ?')->execute([$staffId, $fine, $rentalId]);
        $db->prepare("UPDATE book_copy SET status = 'available' WHERE copy_id = ?")->execute([$t['copy_id']]);
        $db->prepare("UPDATE extension_request SET status = 'rejected', decided_by = ?, decided_at = NOW() WHERE rental_id = ? AND status = 'pending'")
            ->execute([$staffId, $rentalId]);
        $msg = '"' . $t['title'] . '" номыг буцааж хүлээн авлаа.';
        if ($fine > 0) {
            Member::charge($t['member_id'], $fine, 'fine', $rentalId);
            $msg .= " $late хоног хоцорсон тул " . money($fine) . ' торгууль данснаас хасагдлаа.';
        }
        Notification::toMember($t['member_id'], $msg, App::url('account'));
        $db->commit();
        Cache::flushBooks();
        return [true, $msg];
    }

    public static function requestExtension(int $memberId, int $rentalId, string $reason): array
    {
        $db = App::db();
        $st = $db->prepare("SELECT t.*, b.title, m.first_name FROM rental t
            JOIN reservation r ON r.reservation_id = t.reservation_id
            JOIN member m ON m.member_id = r.member_id
            JOIN book_copy bc ON bc.copy_id = r.copy_id JOIN book b ON b.book_id = bc.book_id
            WHERE t.rental_id = ? AND r.member_id = ? AND t.returned_at IS NULL");
        $st->execute([$rentalId, $memberId]);
        $t = $st->fetch();
        if (!$t) {
            return [false, 'Түрээс олдсонгүй.'];
        }
        if (Reservation::lateDays($t['due_at']) > 0) {
            return [false, 'Буцаах хугацаа хэтэрсэн түрээсийг сунгах боломжгүй.'];
        }
        $st = $db->prepare('SELECT 1 FROM extension_request WHERE rental_id = ?');
        $st->execute([$rentalId]);
        if ($st->fetchColumn()) {
            return [false, 'Нэг түрээсэд зөвхөн 1 удаа сунгах хүсэлт гаргана.'];
        }
        $db->prepare('INSERT INTO extension_request (rental_id, reason, requested_at) VALUES (?, ?, NOW())')->execute([$rentalId, $reason]);
        Notification::toStaff('Сунгах хүсэлт: ' . $t['first_name'] . ' - "' . $t['title'] . '"', App::url('requests'));
        return [true, 'Сунгах хүсэлт илгээгдлээ. Ажилтан шийдвэрлэхэд танд мэдэгдэл ирнэ.'];
    }

    public static function pendingRequests(): array
    {
        return App::db()->query("SELECT x.*, t.due_at, t.rented_at, b.title, bc.barcode, m.first_name, m.last_name, m.phone, m.email, m.member_id
            FROM extension_request x
            JOIN rental t ON t.rental_id = x.rental_id
            JOIN reservation r ON r.reservation_id = t.reservation_id
            JOIN member m ON m.member_id = r.member_id
            JOIN book_copy bc ON bc.copy_id = r.copy_id JOIN book b ON b.book_id = bc.book_id
            WHERE x.status = 'pending' ORDER BY x.requested_at")->fetchAll();
    }

    public static function decidedRequests(): array
    {
        return App::db()->query("SELECT x.*, t.due_at, b.title, m.first_name, m.last_name, s.full_name AS staff_name
            FROM extension_request x
            JOIN rental t ON t.rental_id = x.rental_id
            JOIN reservation r ON r.reservation_id = t.reservation_id
            JOIN member m ON m.member_id = r.member_id
            JOIN book_copy bc ON bc.copy_id = r.copy_id JOIN book b ON b.book_id = bc.book_id
            LEFT JOIN staff s ON s.staff_id = x.decided_by
            WHERE x.status <> 'pending' ORDER BY x.decided_at DESC LIMIT 15")->fetchAll();
    }

    public static function decide(int $requestId, int $staffId, bool $approve): ?array
    {
        $db = App::db();
        $db->beginTransaction();
        $st = $db->prepare("SELECT x.*, b.title, m.member_id, m.email, m.first_name FROM extension_request x
            JOIN rental t ON t.rental_id = x.rental_id
            JOIN reservation r ON r.reservation_id = t.reservation_id
            JOIN member m ON m.member_id = r.member_id
            JOIN book_copy bc ON bc.copy_id = r.copy_id JOIN book b ON b.book_id = bc.book_id
            WHERE x.request_id = ? AND x.status = 'pending' AND t.returned_at IS NULL FOR UPDATE");
        $st->execute([$requestId]);
        $x = $st->fetch();
        if (!$x) {
            $db->rollBack();
            return null;
        }
        $db->prepare('UPDATE extension_request SET status = ?, decided_by = ?, decided_at = NOW() WHERE request_id = ?')
            ->execute([$approve ? 'approved' : 'rejected', $staffId, $requestId]);
        if ($approve) {
            $days = App::rule('extension_days');
            $db->prepare("UPDATE rental SET due_at = due_at + INTERVAL $days DAY WHERE rental_id = ?")->execute([$x['rental_id']]);
        }
        $msg = '"' . $x['title'] . '" номын сунгах хүсэлтийг ' . ($approve ? 'ЗӨВШӨӨРЛӨӨ. Буцаах хугацаа ' . App::rule('extension_days') . ' хоногоор сунгагдлаа.' : 'татгалзлаа.');
        Notification::toMember($x['member_id'], $msg, App::url('account'));
        $db->commit();
        $x['message'] = $msg;
        return $x;
    }
}
