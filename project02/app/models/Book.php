<?php
class Book
{
    private const SELECT = "SELECT b.book_id, b.isbn, b.title, b.description, b.publisher, b.published_year,
            b.category_id, b.cover, c.name AS category,
            GROUP_CONCAT(DISTINCT a.name ORDER BY a.name SEPARATOR ', ') AS authors,
            (SELECT COUNT(*) FROM book_copy bc WHERE bc.book_id = b.book_id AND bc.status = 'available') AS available,
            (SELECT COUNT(*) FROM book_copy bc WHERE bc.book_id = b.book_id AND bc.status <> 'removed') AS total
        FROM book b
        JOIN category c ON c.category_id = b.category_id
        LEFT JOIN book_author ba ON ba.book_id = b.book_id
        LEFT JOIN author a ON a.author_id = ba.author_id";

    public static function search(string $q, string $field): array
    {
        $where = '';
        $params = [];
        if ($q !== '') {
            $like = '%' . $q . '%';
            switch ($field) {
                case 'title':
                    $where = 'WHERE b.title LIKE ?';
                    $params = [$like];
                    break;
                case 'content':
                    $where = 'WHERE b.description LIKE ?';
                    $params = [$like];
                    break;
                case 'author':
                    $where = 'WHERE b.book_id IN (SELECT ba2.book_id FROM book_author ba2 JOIN author a2 ON a2.author_id = ba2.author_id WHERE a2.name LIKE ?)';
                    $params = [$like];
                    break;
                case 'isbn':
                    $where = 'WHERE b.isbn LIKE ?';
                    $params = ['%' . str_replace('-', '', $q) . '%'];
                    break;
                default:
                    $where = 'WHERE b.title LIKE ? OR b.description LIKE ? OR b.isbn LIKE ?
                        OR b.book_id IN (SELECT ba2.book_id FROM book_author ba2 JOIN author a2 ON a2.author_id = ba2.author_id WHERE a2.name LIKE ?)';
                    $params = [$like, $like, $like, $like];
            }
        }
        $st = App::db()->prepare(self::SELECT . " $where GROUP BY b.book_id ORDER BY b.title LIMIT 50");
        $st->execute($params);
        return $st->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $st = App::db()->prepare(self::SELECT . ' WHERE b.book_id = ? GROUP BY b.book_id');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function copies(int $bookId): array
    {
        $st = App::db()->prepare("SELECT * FROM book_copy WHERE book_id = ? AND status <> 'removed' ORDER BY barcode");
        $st->execute([$bookId]);
        return $st->fetchAll();
    }

    public static function categories(): array
    {
        return App::db()->query('SELECT * FROM category ORDER BY name')->fetchAll();
    }

    public static function isbnTaken(string $isbn, int $exceptId): bool
    {
        $st = App::db()->prepare('SELECT 1 FROM book WHERE isbn = ? AND book_id <> ?');
        $st->execute([$isbn, $exceptId]);
        return (bool)$st->fetchColumn();
    }

    public static function save(int $id, array $d): int
    {
        $db = App::db();
        $db->beginTransaction();
        try {
            if ($id) {
                $db->prepare('UPDATE book SET isbn=?, title=?, description=?, category_id=?, publisher=?, published_year=?, cover=? WHERE book_id=?')
                    ->execute([$d['isbn'], $d['title'], $d['description'], $d['category_id'], $d['publisher'], $d['published_year'], $d['cover'], $id]);
                $db->prepare('DELETE FROM book_author WHERE book_id = ?')->execute([$id]);
            } else {
                $db->prepare('INSERT INTO book (isbn, title, description, category_id, publisher, published_year, cover) VALUES (?,?,?,?,?,?,?)')
                    ->execute([$d['isbn'], $d['title'], $d['description'], $d['category_id'], $d['publisher'], $d['published_year'], $d['cover']]);
                $id = (int)$db->lastInsertId();
            }

            foreach ($d['authors'] as $name) {
                $db->prepare('INSERT IGNORE INTO author (name) VALUES (?)')->execute([$name]);
                $st = $db->prepare('SELECT author_id FROM author WHERE name = ?');
                $st->execute([$name]);
                $db->prepare('INSERT IGNORE INTO book_author (book_id, author_id) VALUES (?, ?)')->execute([$id, $st->fetchColumn()]);
            }

            $st = $db->prepare("SELECT COUNT(*) FROM book_copy WHERE book_id = ? AND status <> 'removed'");
            $st->execute([$id]);
            $current = (int)$st->fetchColumn();
            for ($i = $current; $i < $d['copies']; $i++) {
                $db->prepare('INSERT INTO book_copy (book_id, barcode) VALUES (?, ?)')
                    ->execute([$id, 'LIB-' . strtoupper(bin2hex(random_bytes(4)))]);
            }
            if ($d['copies'] < $current) {
                $db->prepare("UPDATE book_copy SET status = 'removed' WHERE book_id = ? AND status = 'available' ORDER BY copy_id DESC LIMIT " . ($current - $d['copies']))
                    ->execute([$id]);
            }

            $db->commit();
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
        Cache::flushBooks();
        return $id;
    }

    public static function delete(int $id): bool
    {
        $st = App::db()->prepare("SELECT COUNT(*) FROM book_copy bc JOIN reservation r ON r.copy_id = bc.copy_id WHERE bc.book_id = ?");
        $st->execute([$id]);
        if ($st->fetchColumn() > 0) {
            return false;
        }
        $book = self::find($id);
        App::db()->prepare('DELETE FROM book WHERE book_id = ?')->execute([$id]);
        if ($book) {
            Cover::remove($book['cover']);
        }
        Cache::flushBooks();
        return true;
    }
}
