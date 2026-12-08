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

## Ачааллын тест — 50 хэрэглэгч (MySQL vs Redis)

`goodlist.php` ба `goodsearch.php`-д `?cache=off` нэмбэл кээшийг алгасаж
шууд MySQL-ээс уншина. Ингэснээр нэг хуудсыг хоёр аргаар харьцуулна.

- `bench/bench.js` — 50 тусдаа хэрэглэгч нэвтэрч, зэрэг хүсэлт илгээнэ (Node 18+):
  ```
  node bench/bench.js 50 20
  PASS=123 ONLY=search SEARCH=Pet4999 node bench/bench.js 50 20
  ```
  `PASS` — admin@test.mn-ийн нууц үг, `ONLY=search` — зөвхөн хайлтыг шалгана.
- `bench/big-pets.sql` — `pet` хүснэгтэд 50000 мөр нэмнэ. Буцаахдаа `pet.sql`-г ажиллуулна.
- `bench/lab07.postman_collection.json` — Postman-д Import хийгээд
  Run collection → Performance → 50 virtual users.

Үр дүн (50 хэрэглэгч × 20 хүсэлт = 1000 хүсэлт):

| Тест | Дундаж | p95 | Хүсэлт/сек |
|---|---|---|---|
| 11 мөр, Search - MySQL | 53 ms | 87 ms | 895 |
| 11 мөр, Search - Redis | 52 ms | 94 ms | 926 |
| 50011 мөр, Search - MySQL | 207 ms | 321 ms | 203 |
| 50011 мөр, Search - Redis | 57 ms | 88 ms | 841 |

Дүгнэлт: өгөгдөл бага үед MySQL ч хурдан тул ялгаа бараг алга. 50000 мөр
дээр `LIKE '%...%'` хайлт бүх мөрийг шалгах тул MySQL удааширч, Redis
ойролцоогоор **4 дахин** олон хүсэлт/сек даана. Бүх 50000 мөрийг нэг List
хуудсанд гаргахад (21MB) аль аль нь удаан тул кээш биш pagination хэрэгтэй.
