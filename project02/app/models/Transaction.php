<?php
class Transaction
{
    public static function add(int $memberId, int $amount, string $type, ?int $rentalId = null, ?int $staffId = null): void
    {
        App::db()->prepare('INSERT INTO account_transaction (member_id, amount, type, rental_id, staff_id, created_at) VALUES (?,?,?,?,?,NOW())')
            ->execute([$memberId, $amount, $type, $rentalId, $staffId]);
    }

    public static function forMember(int $memberId): array
    {
        $st = App::db()->prepare('SELECT * FROM account_transaction WHERE member_id = ? ORDER BY created_at DESC, transaction_id DESC LIMIT 30');
        $st->execute([$memberId]);
        return $st->fetchAll();
    }
}
