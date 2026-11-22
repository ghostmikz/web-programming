<?php
class Member
{
    public static function find(int $id): ?array
    {
        $st = App::db()->prepare('SELECT * FROM member WHERE member_id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $st = App::db()->prepare('SELECT * FROM member WHERE email = ?');
        $st->execute([$email]);
        return $st->fetch() ?: null;
    }

    public static function exists(string $column, string $value): bool
    {
        $allowed = ['email', 'phone', 'register_no'];
        if (!in_array($column, $allowed, true)) {
            return false;
        }
        $st = App::db()->prepare("SELECT 1 FROM member WHERE $column = ?");
        $st->execute([$value]);
        return (bool)$st->fetchColumn();
    }

    public static function create(array $d): string
    {
        $token = bin2hex(random_bytes(32));
        App::db()->prepare('INSERT INTO member (last_name, first_name, register_no, phone, email, address, password_hash, verify_token)
                VALUES (?,?,?,?,?,?,?,?)')
            ->execute([$d['last_name'], $d['first_name'], $d['register_no'], $d['phone'], $d['email'], $d['address'],
                password_hash($d['password'], PASSWORD_DEFAULT), hash('sha256', $token)]);
        $id = (int)App::db()->lastInsertId();
        $max = (int)App::db()->query('SELECT COALESCE(MAX(notification_id), 0) FROM notification')->fetchColumn();
        App::db()->prepare('INSERT INTO member_seen (member_id, last_notification_id) VALUES (?, ?)')->execute([$id, $max]);
        return $token;
    }

    public static function verify(string $token): ?array
    {
        $db = App::db();
        $st = $db->prepare('SELECT * FROM member WHERE verify_token = ? AND is_verified = 0');
        $st->execute([hash('sha256', $token)]);
        $m = $st->fetch();
        if (!$m) {
            return null;
        }
        $bonus = App::rule('signup_bonus');
        $db->beginTransaction();
        $db->prepare('UPDATE member SET is_verified = 1, verify_token = NULL, balance = balance + ? WHERE member_id = ?')
            ->execute([$bonus, $m['member_id']]);
        Transaction::add($m['member_id'], $bonus, 'bonus');
        $db->commit();
        return $m;
    }

    public static function findByPhone(string $phone): ?array
    {
        $st = App::db()->prepare('SELECT * FROM member WHERE phone = ?');
        $st->execute([$phone]);
        return $st->fetch() ?: null;
    }

    public static function topUp(int $memberId, int $amount, int $staffId): void
    {
        $db = App::db();
        $db->beginTransaction();
        try {
            $db->prepare('UPDATE member SET balance = balance + ? WHERE member_id = ?')->execute([$amount, $memberId]);
            Transaction::add($memberId, $amount, 'topup', null, $staffId);
            Notification::toMember($memberId, 'Таны дансыг ' . money($amount) . '-өөр цэнэглэлээ.', App::url('account'));
            $db->commit();
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public static function charge(int $memberId, int $amount, string $type, int $rentalId): void
    {
        App::db()->prepare('UPDATE member SET balance = balance - ? WHERE member_id = ?')->execute([$amount, $memberId]);
        Transaction::add($memberId, -$amount, $type, $rentalId);
    }
}
