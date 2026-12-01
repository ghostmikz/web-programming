# Лаборатори 7 — Redis кээшлэлт

Lab06-ийн `good*` хуудсуудад серверийн тал дээр Redis кээш нэмж, ӨС-д давтан
хандахыг багасгав. Бааз: `webprogramming`, хүснэгт: `pet`.

## Тохиргоо

- Redis суулгасан (Debian: `sudo apt install redis-server`, порт 6379).
- PHP talаас `php_redis.dll` extension нь зөвхөн Windows-д тул энд **Predis**
  (цэвэр PHP сан) ашиглав. `composer require predis/predis` →
  `vendor/` дотор байна, нэмэлт extension шаардахгүй.
- Redis ажиллаж буйг шалгах: `redis-cli ping` → `PONG`.
- Туршилтын өгөгдөл: `/opt/lampp/bin/mysql -uroot webprogramming < pet.sql`
  (`pet` хүснэгтийг **хоослоод** 11 жишээ амьтан нэмнэ).

## Хэрхэн ажилладаг

- `cache.php` — Predis client үүсгэнэ (`$cache`), Redis унтарсан үед `null`
  болж систем ӨС-оор аюулгүй ажиллана. `flush_pet_cache()` функц кээшийг цэвэрлэнэ.
- `goodlist.php` — pet жагсаалтыг `pet:list` түлхүүрт **60 секунд** кээшлэнэ.
  Кээш байхгүй бол ӨС-оос уншиж кээшлэнэ (дэлгэцэд **MYSQL**), байгаа бол
  кээшээс уншина (**REDIS**).
- `goodsearch.php` — нэрээр хайна. Түлхүүр нь **параметерээс хамаарна**:
  `pet:search:<нэр>`. Кээш байхгүй бол ӨС-оос хайж **10 минут** (600с) кээшлэнэ.
  Дараагийн ижил хайлт кээшээс уншина.
- `goodregister.php`, `goodedit.php`, `gooddelete.php` — өгөгдөлд өөрчлөлт
  ороход `flush_pet_cache()`-р кээшийг флаш хийнэ (жишээ нь Buffball-ийг засахад
  хуучирсан кээш устана).

## Шалгах

1. `goodlogin.php`-р нэвтэрнэ (admin@test.mn / admin123).
2. List хуудсыг нээнэ → эхний удаа "MYSQL", дахин ачаалахад "REDIS".
3. Search дээр нэр хайна → эхний удаа "MYSQL", дахин хайхад "REDIS".
4. Нэг pet-ийг засаад List-рүү буцахад дахин "MYSQL" (кээш флаш хийгдсэн).

## Алхам 5 — LRU / MFU (бие даан судлах)

Redis-ийн санах ой дүүрэх үед аль түлхүүрийг хасахыг `maxmemory` ба
`maxmemory-policy`-р тохируулна (`/etc/redis/redis.conf`):

- **LRU (Least Recently Used)** — хамгийн удаан хугацаанд ашиглагдаагүй түлхүүрийг
  эхэлж хасна. Redis policy: `allkeys-lru`. Сүүлд хандсан өгөгдөл кээшид үлдэнэ.
- **MFU-ийн эсрэг — LFU (Least Frequently Used)** — хамгийн цөөн удаа хандсан
  түлхүүрийг хасна. Redis policy: `allkeys-lfu`. MFU (хамгийн их хандсаныг
  үлдээх) зарчим нь LFU-гийн суурь санаа юм.
- Жишээ тохиргоо:
  ```
  maxmemory 100mb
  maxmemory-policy allkeys-lru
  ```
  `redis-cli info stats`-аас `keyspace_hits` / `keyspace_misses`-р хандалтыг
  тоолж болно.
