<?php
require __DIR__ . "/vendor/autoload.php";

$cache = null;
try {
    $cache = new Predis\Client([
        "scheme" => "tcp",
        "host"   => "127.0.0.1",
        "port"   => 6379,
    ]);
    $cache->ping();
} catch (Exception $e) {
    $cache = null;
}

function flush_pet_cache($cache)
{
    if (!$cache) {
        return;
    }
    $cache->del("pet:list");
    $keys = $cache->keys("pet:search:*");
    if ($keys) {
        $cache->del($keys);
    }
}
