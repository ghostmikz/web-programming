<?php
class App
{
    public static array $config = [];
    private static ?PDO $pdo = null;

    public static function db(): PDO
    {
        if (self::$pdo === null) {
            $c = self::$config['db'];
            self::$pdo = new PDO($c['dsn'], $c['user'], $c['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            self::$pdo->exec("SET time_zone = '+08:00'");
        }
        return self::$pdo;
    }

    public static function rule(string $key): int
    {
        return self::$config['rules'][$key];
    }

    public static function url(string $route = 'home', array $params = []): string
    {
        $q = http_build_query(['r' => $route] + $params);
        return 'index.php?' . $q;
    }
}
