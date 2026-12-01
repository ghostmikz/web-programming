# Лаборатори 8 — Laravel MVC

Laravel 12 дээр замчлал, баталгаажуулалт, мастер&контент хуудас, өгөгдлийн
сантай ажиллах (CRUD) болон ӨС-ийн transaction. Бааз: `webprogramming`,
хүснэгт: `accounts`, `transactions`.

## Тохиргоо

1. `sudo /opt/lampp/lampp start` (MySQL ажиллах ёстой).
2. Энэ хавтаст:
   ```
   composer install
   cp .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve --port=8000
   ```
3. Нээх: <http://localhost:8000/student>

`vendor/` хавтас git-д ороогүй (92MB), `composer install`-р татна.
`migrate --seed` нь `accounts`, `transactions` хүснэгтийг үүсгээд 4 жишээ данс нэмнэ.

## Хэсэг-1 (массив)

- Оюутны мэдээлэл `app/Data/Students.php` дахь массивт (код, овог, нэр, нас, хүйс, утас, хаяг).
- `/student` — бүх оюутны код, холбоос хэлбэрээр.
- `/student/{id}` — тухайн кодтой оюутны дэлгэрэнгүй (`StudentController@show`). Код олдохгүй бол 404.
- `/search` — оюутны кодоор хайна (`SearchController`). Баталгаажуулалт:
  хоосон байж болохгүй, зөвхөн тоо болон үсэг. Алдааны мэдээлэл монголоор.
- Бүх хуудас `resources/views/layouts/master.blade.php` мастер хуудсыг
  `@extends` / `@section('content')`-оор ашиглана.

## Хэсэг-2 (ӨС)

- Migration: `database/migrations/*_create_accounts_table.php`,
  `*_create_transactions_table.php` (баганууд даалгаврын хүснэгттэй ижил).
- `/account` — бүх данс: дугаар, нэр, үлдэгдэл (Read).
- `/account/{дугаар}` — тухайн дансны орлого, зарлагын бүх гүйлгээ (Read).
- `/transaction` — гүйлгээ хийх форм (`TransactionController@store`):
  - гүйлгээг `transactions`-д нэмнэ (Create), илгээгчийн үлдэгдлийг хасаж
    хүлээн авагчийнхыг нэмнэ (Update);
  - бүгд `DB::transaction()` дотор, хоёр дансыг `lockForUpdate()`-р түгжинэ —
    аль нэг алхам алдаатай бол бүгд буцна;
  - данс байгаа эсэх, үлдэгдэл хүрэлцэх эсэх, ижил данс руу шилжүүлж
    байгаа эсэхийг шалгаж, алдааг монголоор харуулна.

## Шалгах

1. `/student` → код дээр дарахад дэлгэрэнгүй гарна.
2. `/search` → хоосон, `B16-09` гэх мэт оруулахад алдаа; `B160930001` → олдоно.
3. `/transaction` → 260405-аас 425001 руу 12 шилжүүлэх → `/account`-д
   үлдэгдэл 238 / 22 болно, `/account/260405`-д гүйлгээ харагдана.
4. 425001-ээс 9999 шилжүүлэх → "Дансны үлдэгдэл хүрэлцэхгүй байна."
5. Жишээ өгөгдлийг буцаах: `php artisan db:seed`.
