<?php
class Reservation
{
    public const MAX_ACTIVE = 3;

    public static function expireOld(): void
    {
        $db = App::db();
        $rows = $db->query("SELECT r.reservation_id, r.member_id, r.copy_id, b.title FROM reservation r
            JOIN book_copy bc ON bc.copy_id = r.copy_id JOIN book b ON b.book_id = bc.book_id
            WHERE r.status = 'active' AND r.expires_at < NOW()")->fetchAll();
        foreach ($rows as $r) {
            $db->beginTransaction();
            $db->prepare("UPDATE reservation SET status = 'expired' WHERE reservation_id = ? AND status = 'active'")->execute([$r['reservation_id']]);
            $db->prepare("UPDATE book_copy SET status = 'available' WHERE copy_id = ? AND status = 'reserved'")->execute([$r['copy_id']]);
            Notification::toMember($r['member_id'], 'Захиалга ' . order_no($r['reservation_id']) . ' ("' . $r['title'] . '") хугацаандаа аваагүй тул цуцлагдлаа.', App::url('account'));
            $db->commit();
        }
        if ($rows) {
            Cache::flushBooks();
        }
    }

    public static function create(array $member, int $bookId): array
    {
        $db = App::db();
        if (!$member['is_verified']) {
            return [false, 'Эхлээд и-мэйл хаягаа баталгаажуулна уу.'];
        }
        if ($member['balance'] < App::rule('rent_fee')) {
            return [false, 'Дансны үлдэгдэл хүрэлцэхгүй байна. Түрээсийн төлбөр ' . money(App::rule('rent_fee')) . '.'];
        }

        $st = $db->prepare("SELECT COUNT(*) FROM reservation r LEFT JOIN rental t ON t.reservation_id = r.reservation_id
            WHERE r.member_id = ? AND (r.status = 'active' OR (r.status = 'picked_up' AND t.returned_at IS NULL))");
        $st->execute([$member['member_id']]);
        if ($st->fetchColumn() >= self::MAX_ACTIVE) {
            return [false, 'Нэг гишүүн нэгэн зэрэг ' . self::MAX_ACTIVE . '-аас олон ном захиалах/түрээслэх боломжгүй.'];
        }

        $st = $db->prepare("SELECT 1 FROM reservation r JOIN book_copy bc ON bc.copy_id = r.copy_id
            LEFT JOIN rental t ON t.reservation_id = r.reservation_id
            WHERE r.member_id = ? AND bc.book_id = ? AND (r.status = 'active' OR (r.status = 'picked_up' AND t.returned_at IS NULL))");
        $st->execute([$member['member_id'], $bookId]);
        if ($st->fetchColumn()) {
            return [false, 'Та энэ номыг аль хэдийн захиалсан эсвэл түрээсэлж байна.'];
        }

        $db->beginTransaction();
        $st = $db->prepare("SELECT copy_id FROM book_copy WHERE book_id = ? AND status = 'available' ORDER BY copy_id LIMIT 1 FOR UPDATE");
        $st->execute([$bookId]);
        $copyId = $st->fetchColumn();
        if (!$copyId) {
            $db->rollBack();
            return [false, 'Уучлаарай, энэ номын чөлөөтэй хувь одоогоор алга.'];
        }
        $hours = App::rule('reservation_hours');
        $db->prepare("UPDATE book_copy SET status = 'reserved' WHERE copy_id = ?")->execute([$copyId]);
        $db->prepare("INSERT INTO reservation (member_id, copy_id, created_at, expires_at) VALUES (?, ?, NOW(), NOW() + INTERVAL $hours HOUR)")
            ->execute([$member['member_id'], $copyId]);
        $id = (int)$db->lastInsertId();
        $book = Book::find($bookId);
        Notification::toStaff('Шинэ захиалга ' . order_no($id) . ': ' . $member['first_name'] . ' - "' . $book['title'] . '"', App::url('desk', ['q' => order_no($id)]));
        $db->commit();
        Cache::flushBooks();
        return [true, $id];
    }

    public static function cancel(int $memberId, int $id): bool
    {
        $db = App::db();
        $db->beginTransaction();
        $st = $db->prepare("SELECT copy_id FROM reservation WHERE reservation_id = ? AND member_id = ? AND status = 'active' FOR UPDATE");
        $st->execute([$id, $memberId]);
        $copyId = $st->fetchColumn();
        if (!$copyId) {
            $db->rollBack();
            return false;
        }
        $db->prepare("UPDATE reservation SET status = 'cancelled' WHERE reservation_id = ?")->execute([$id]);
        $db->prepare("UPDATE book_copy SET status = 'available' WHERE copy_id = ?")->execute([$copyId]);
        $db->commit();
        Cache::flushBooks();
        return true;
    }

    private const HISTORY = "SELECT r.reservation_id, r.created_at, r.expires_at, r.status, r.member_id,
            b.book_id, b.title, b.cover, bc.barcode,
            (SELECT GROUP_CONCAT(a.name ORDER BY a.name SEPARATOR ', ') FROM book_author ba JOIN author a ON a.author_id = ba.author_id WHERE ba.book_id = b.book_id) AS authors,
            t.rental_id, t.rented_at, t.due_at, t.returned_at, t.fine,
            x.status AS ext_status, x.requested_at AS ext_requested_at,
            m.first_name, m.last_name, m.phone, m.balance
        FROM reservation r
        JOIN book_copy bc ON bc.copy_id = r.copy_id
        JOIN book b ON b.book_id = bc.book_id
        JOIN member m ON m.member_id = r.member_id
        LEFT JOIN rental t ON t.reservation_id = r.reservation_id
        LEFT JOIN extension_request x ON x.rental_id = t.rental_id";

    public static function forMember(int $memberId): array
    {
        $st = App::db()->prepare(self::HISTORY . ' WHERE r.member_id = ? ORDER BY r.reservation_id DESC');
        $st->execute([$memberId]);
        return $st->fetchAll();
    }

    public static function deskSearch(string $q): array
    {
        $q = trim($q);
        $open = "(r.status = 'active' OR (r.status = 'picked_up' AND t.returned_at IS NULL))";
        if (preg_match('/^[Rr]0*(\d{1,9})$/', $q, $m) || preg_match('/^0*(\d{1,7})$/', $q, $m)) {
            $st = App::db()->prepare(self::HISTORY . " WHERE r.reservation_id = ? AND $open");
            $st->execute([(int)$m[1]]);
        } elseif (preg_match('/^\d{8}$/', $q)) {
            $st = App::db()->prepare(self::HISTORY . " WHERE m.phone = ? AND $open ORDER BY r.reservation_id");
            $st->execute([$q]);
        } elseif (preg_match('/^LIB-[A-Z0-9]+$/i', $q)) {
            $st = App::db()->prepare(self::HISTORY . " WHERE bc.barcode = ? AND $open");
            $st->execute([strtoupper($q)]);
        } else {
            $like = '%' . $q . '%';
            $st = App::db()->prepare(self::HISTORY . " WHERE (m.first_name LIKE ? OR m.last_name LIKE ? OR b.title LIKE ?) AND $open ORDER BY r.reservation_id");
            $st->execute([$like, $like, $like]);
        }
        return $st->fetchAll();
    }

    public static function openAll(): array
    {
        return App::db()->query(self::HISTORY . " WHERE r.status = 'active' OR (r.status = 'picked_up' AND t.returned_at IS NULL)
            ORDER BY CASE WHEN r.status = 'active' THEN r.expires_at ELSE t.due_at END")->fetchAll();
    }

    public static function lateDays(string $dueAt, ?string $until = null): int
    {
        $diff = strtotime($until ?? 'now') - strtotime($dueAt);
        return $diff > 0 ? (int)ceil($diff / 86400) : 0;
    }
}
