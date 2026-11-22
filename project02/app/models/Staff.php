<?php
class Staff
{
    public static function findByEmail(string $email): ?array
    {
        $st = App::db()->prepare('SELECT * FROM staff WHERE email = ?');
        $st->execute([$email]);
        return $st->fetch() ?: null;
    }

    public static function all(): array
    {
        return App::db()->query('SELECT staff_id, full_name, email, role, created_at FROM staff ORDER BY role, full_name')->fetchAll();
    }

    public static function create(string $name, string $email, string $password, string $role): void
    {
        $db = App::db();
        $db->prepare('INSERT INTO staff (full_name, email, password_hash, role) VALUES (?,?,?,?)')
            ->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
        $id = (int)$db->lastInsertId();
        $max = (int)$db->query('SELECT COALESCE(MAX(notification_id), 0) FROM notification')->fetchColumn();
        $db->prepare('INSERT INTO staff_seen (staff_id, last_notification_id) VALUES (?, ?)')->execute([$id, $max]);
    }

    public static function delete(int $id): bool
    {
        $st = App::db()->prepare('SELECT COUNT(*) FROM rental WHERE issued_by = ? OR received_by = ?');
        $st->execute([$id, $id]);
        $st2 = App::db()->prepare('SELECT COUNT(*) FROM extension_request WHERE decided_by = ?');
        $st2->execute([$id]);
        if ($st->fetchColumn() > 0 || $st2->fetchColumn() > 0) {
            return false;
        }
        App::db()->prepare('DELETE FROM staff WHERE staff_id = ?')->execute([$id]);
        return true;
    }
}
