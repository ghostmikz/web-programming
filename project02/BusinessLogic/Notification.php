<?php
class Notification
{
    public static function toStaff(string $message, string $link = ''): void
    {
        App::db()->prepare('INSERT INTO notification (for_staff, message, link, created_at) VALUES (1, ?, ?, NOW())')
            ->execute([$message, $link]);
    }

    public static function toMember(int $memberId, string $message, string $link = ''): void
    {
        App::db()->prepare('INSERT INTO notification (member_id, message, link, created_at) VALUES (?, ?, ?, NOW())')
            ->execute([$memberId, $message, $link]);
    }

    public static function newFor(array $user): array
    {
        $db = App::db();
        if ($user['type'] === 'staff') {
            $st = $db->prepare('SELECT n.* FROM notification n JOIN staff_seen s ON s.staff_id = ?
                WHERE n.for_staff = 1 AND n.notification_id > s.last_notification_id ORDER BY n.notification_id');
        } else {
            $st = $db->prepare('SELECT n.* FROM notification n JOIN member_seen s ON s.member_id = ?
                WHERE n.member_id = s.member_id AND n.notification_id > s.last_notification_id ORDER BY n.notification_id');
        }
        $st->execute([$user['id']]);
        return $st->fetchAll();
    }

    public static function markSeen(array $user, int $lastId): void
    {
        $table = $user['type'] === 'staff' ? 'staff_seen' : 'member_seen';
        $col = $user['type'] === 'staff' ? 'staff_id' : 'member_id';
        App::db()->prepare("UPDATE $table SET last_notification_id = GREATEST(last_notification_id, ?) WHERE $col = ?")
            ->execute([$lastId, $user['id']]);
    }

    public static function recent(array $user, int $limit = 8): array
    {
        if ($user['type'] === 'staff') {
            $st = App::db()->prepare("SELECT * FROM notification WHERE for_staff = 1 ORDER BY notification_id DESC LIMIT $limit");
            $st->execute();
        } else {
            $st = App::db()->prepare("SELECT * FROM notification WHERE member_id = ? ORDER BY notification_id DESC LIMIT $limit");
            $st->execute([$user['id']]);
        }
        return $st->fetchAll();
    }
}
