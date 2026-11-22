<?php
class Category
{
    public static function allWithCounts(): array
    {
        return App::db()->query('SELECT c.category_id, c.name, COUNT(b.book_id) AS books
            FROM category c LEFT JOIN book b ON b.category_id = c.category_id
            GROUP BY c.category_id ORDER BY c.name')->fetchAll();
    }

    public static function nameTaken(string $name, int $exceptId): bool
    {
        $st = App::db()->prepare('SELECT 1 FROM category WHERE name = ? AND category_id <> ?');
        $st->execute([$name, $exceptId]);
        return (bool)$st->fetchColumn();
    }

    public static function save(int $id, string $name): void
    {
        if ($id) {
            App::db()->prepare('UPDATE category SET name = ? WHERE category_id = ?')->execute([$name, $id]);
        } else {
            App::db()->prepare('INSERT INTO category (name) VALUES (?)')->execute([$name]);
        }
        Cache::flushBooks();
    }

    public static function delete(int $id): bool
    {
        $st = App::db()->prepare('SELECT COUNT(*) FROM book WHERE category_id = ?');
        $st->execute([$id]);
        if ($st->fetchColumn() > 0) {
            return false;
        }
        App::db()->prepare('DELETE FROM category WHERE category_id = ?')->execute([$id]);
        return true;
    }
}
