<?php
class Cache
{
    private static $redis = false;
    private static string $prefix = 'library:';

    private static function redis(): ?Predis\Client
    {
        if (self::$redis === false) {
            try {
                $c = App::$config['redis'];
                $client = new Predis\Client(['host' => $c['host'], 'port' => $c['port'], 'timeout' => 0.5]);
                $client->ping();
                self::$redis = $client;
            } catch (Throwable $e) {
                self::$redis = null;
            }
        }
        return self::$redis;
    }

    private static function file(string $key): string
    {
        return __DIR__ . '/../../storage/cache/' . md5($key) . '.json';
    }

    public static function get(string $key)
    {
        if ($r = self::redis()) {
            $v = $r->get(self::$prefix . $key);
            return $v === null ? null : json_decode($v, true);
        }
        $f = self::file($key);
        if (!is_file($f)) {
            return null;
        }
        $item = json_decode(file_get_contents($f), true);
        return ($item['expires'] ?? 0) > time() ? $item['value'] : null;
    }

    public static function set(string $key, $value, int $ttl): void
    {
        if ($r = self::redis()) {
            $r->setex(self::$prefix . $key, $ttl, json_encode($value, JSON_UNESCAPED_UNICODE));
            return;
        }
        file_put_contents(self::file($key), json_encode(['expires' => time() + $ttl, 'value' => $value], JSON_UNESCAPED_UNICODE));
    }

    public static function remember(string $key, int $ttl, callable $fn, ?bool &$hit = null)
    {
        $v = self::get($key);
        $hit = $v !== null;
        if ($v === null) {
            $v = $fn();
            self::set($key, $v, $ttl);
        }
        return $v;
    }

    public static function flushBooks(): void
    {
        if ($r = self::redis()) {
            $keys = $r->keys(self::$prefix . 'books:*');
            if ($keys) {
                $r->del($keys);
            }
            return;
        }
        foreach (glob(__DIR__ . '/../../storage/cache/*.json') as $f) {
            unlink($f);
        }
    }

    public static function driver(): string
    {
        return self::redis() ? 'Redis' : 'File';
    }
}
