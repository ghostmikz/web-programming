USE online_library;

INSERT INTO staff (staff_id, full_name, email, password_hash, role) VALUES (3, 'Г. Сараа', 'saraa@library.mn', '$2y$10$ZCpxvFMr.xIdepWt1Upqpu1egUGxWEV3Pgx1flgYX7Td0WPbv3MRa', 'worker');

UPDATE member SET balance = 43000, created_at = NOW() - INTERVAL 40 DAY WHERE member_id = 1;
DELETE FROM account_transaction;
INSERT INTO member (member_id, last_name, first_name, register_no, phone, email, address, password_hash, balance, is_verified, verify_token, created_at) VALUES
(2, 'Дорж', 'Бат-Эрдэнэ', 'УП98051234', '88104455', 'baterdene@example.com', 'Улаанбаатар, БЗД, 4-р хороо', '$2y$10$ItKdYM8iJN5ZQZ.yBhsP7OGvatC1KOYCI6RG4pZ9CQpIaJBd99uru', 31000, 1, NULL, NOW() - INTERVAL 34 DAY),
(3, 'Болд', 'Сарангэрэл', 'ЧЕ00031578', '95117788', 'sarangerel@example.com', 'Улаанбаатар, ХУД, 11-р хороо', '$2y$10$ItKdYM8iJN5ZQZ.yBhsP7OGvatC1KOYCI6RG4pZ9CQpIaJBd99uru', 43000, 1, NULL, NOW() - INTERVAL 31 DAY),
(4, 'Ганзориг', 'Тэмүүлэн', 'УБ01122045', '99448821', 'temuulen@example.com', 'Улаанбаатар, СХД, 20-р хороо', '$2y$10$ItKdYM8iJN5ZQZ.yBhsP7OGvatC1KOYCI6RG4pZ9CQpIaJBd99uru', 46500, 1, NULL, NOW() - INTERVAL 28 DAY),
(5, 'Мөнх', 'Энхжин', 'ДА97090311', '86031290', 'enkhjin@example.com', 'Дархан, 7-р баг', '$2y$10$ItKdYM8iJN5ZQZ.yBhsP7OGvatC1KOYCI6RG4pZ9CQpIaJBd99uru', 3000, 1, NULL, NOW() - INTERVAL 25 DAY),
(6, 'Цэнд', 'Анударь', 'УЕ02041166', '99887766', 'anudari@example.com', 'Улаанбаатар, ЧД, 3-р хороо', '$2y$10$ItKdYM8iJN5ZQZ.yBhsP7OGvatC1KOYCI6RG4pZ9CQpIaJBd99uru', 0, 0, 'bc749e7e64d800f124f22b87d8899b0d0c80be59acb36ba988eab99a7bdde6a6', NOW() - INTERVAL 1 HOUR);


INSERT INTO author (author_id, name) VALUES
(1, 'Robert C. Martin'),
(2, 'Joshua Bloch'),
(3, 'Thomas H. Cormen'),
(4, 'Charles E. Leiserson'),
(5, 'Ronald L. Rivest'),
(6, 'Clifford Stein'),
(7, 'Eric Freeman'),
(8, 'Elisabeth Robson'),
(9, 'Stephen Hawking'),
(10, 'Yuval Noah Harari'),
(11, 'George Orwell'),
(12, 'Harper Lee'),
(13, 'Jane Austen'),
(14, 'J. D. Salinger'),
(15, 'Celeste Ng'),
(16, 'James Clear'),
(17, 'Antoine de Saint-Exupery');

INSERT INTO book (book_id, isbn, title, description, category_id, publisher, published_year, cover) VALUES
(1, '9780132350884', 'Clean Code', 'Цэвэр, уншигдахуйц код бичих зарчмууд. Нэрлэлт, функц, тайлбар, алдаа боловсруулалт, тест бичих аргыг жишээгээр тайлбарласан програмистуудын заавал унших ном.', 4, 'Prentice Hall', 2008, 'd66e3123902d870bd2047950.jpg'),
(2, '9780134685991', 'Effective Java', 'Java хэлээр чанартай код бичих 90 зөвлөмж. Объект үүсгэх, generics, lambda, stream, давхар урсгалын зөв хэрэглээг тайлбарласан гуравдугаар хэвлэл.', 4, 'Addison-Wesley', 2018, '9a8405f1ba6ffa7132d1050b.jpg'),
(3, '9780262033848', 'Introduction to Algorithms', 'Алгоритм ба өгөгдлийн бүтцийн суурь сурах бичиг. Эрэмбэлэлт, граф, динамик програмчлал, хайлтын модыг математик баталгаатай тайлбарлана.', 4, 'MIT Press', 2009, 'aa6fd91921901b989aa23a7a.jpg'),
(4, '9780596007126', 'Head First Design Patterns', 'Объект хандлагат програмчлалын загварууд (design patterns)-ыг зураг, жишээгээр хялбар ойлгуулах ном. Strategy, Observer, Factory, Singleton гэх мэт.', 4, 'O''Reilly Media', 2004, '1e3e0799bfd6cf8e1cb870b2.jpg'),
(5, '9780553380163', 'A Brief History of Time', 'Орчлон ертөнцийн үүсэл, хар нүх, цаг хугацааны мөн чанарын тухай Стивен Хокингийн алдартай шинжлэх ухааны ном.', 3, 'Bantam', 1998, '972bc6bf003e6a8cfec654ed.jpg'),
(6, '9780062316097', 'Sapiens', 'Хүн төрөлхтний товч түүх: танин мэдэхүйн хувьсгал, хөдөө аж ахуйн хувьсгал, шинжлэх ухааны хувьсгалаас өнөөг хүртэл.', 2, 'Harper', 2015, '63803f3e114663cb8ff189a1.jpg'),
(7, '9780451524935', '1984', 'Бүх зүйлийг хянадаг тоталитар төрийн дор амьдрах Уинстон Смитийн тухай дистопи роман. "Том ах чамайг харж байна."', 1, 'Signet Classic', 1961, 'c592e031bb870f8c565a3271.jpg'),
(8, '9780061120084', 'To Kill a Mockingbird', 'Америкийн өмнөд хэсгийн жижиг хотод өрнөх шударга ёс, арьс өнгөөр ялгаварлалын тухай Пулитцерийн шагналт роман.', 1, 'Harper Perennial', 2006, '05d3013bcef4d758abbdabde.jpg'),
(9, '9780141439518', 'Pride and Prejudice', 'Элизабет Беннет ба ноён Дарси хоёрын хайр, бардамнал, өрөөсгөл үзлийн тухай сонгодог англи роман.', 1, 'Penguin Classics', 2002, '00db68b428aa3b1e7560a6a6.jpg'),
(10, '9780316769488', 'The Catcher in the Rye', 'Сургуулиасаа хөөгдсөн өсвөр насны Холден Колфилдын Нью-Йорк дахь гурван өдрийн тухай роман.', 1, 'Little, Brown', 1991, '7dfcabef67ee44504c8f2029.jpg'),
(11, '9780143127550', 'Everything I Never Told You', 'Охиноо алдсан гэр бүлийн нууц, хүлээлт, хоорондын харилцааны тухай сэтгэл хөдлөм роман.', 1, 'Penguin Books', 2015, 'a751e659a67d8156a8254554.jpg'),
(12, '9780735211292', 'Atomic Habits', 'Жижиг дадлуудыг өдөр бүр сайжруулж том үр дүнд хүрэх практик арга. Сайн дадал тогтоож, муу дадлаас салах дөрвөн хууль.', 6, 'Avery', 2018, 'b835931eec3b925b5b43c289.jpg'),
(13, '9780156012195', 'Бяцхан ханхүү', 'Бяцхан ханхүүгийн гариг хоорондын аялал, нөхөрлөл, хайрын тухай насанд хүрэгчдэд ч зориулсан үлгэр.', 5, 'Harcourt', 2000, 'c739e5e20ddd2373b6a6512d.jpg');

INSERT INTO book_author (book_id, author_id) VALUES
(1, 1),
(2, 2),
(3, 3),
(3, 4),
(3, 5),
(3, 6),
(4, 7),
(4, 8),
(5, 9),
(6, 10),
(7, 11),
(8, 12),
(9, 13),
(10, 14),
(11, 15),
(12, 16),
(13, 17);

INSERT INTO book_copy (copy_id, book_id, barcode, status) VALUES
(1, 1, 'LIB-0001', 'rented'),
(2, 1, 'LIB-0002', 'available'),
(3, 2, 'LIB-0003', 'available'),
(4, 2, 'LIB-0004', 'available'),
(5, 3, 'LIB-0005', 'rented'),
(6, 3, 'LIB-0006', 'available'),
(7, 4, 'LIB-0007', 'rented'),
(8, 5, 'LIB-0008', 'reserved'),
(9, 6, 'LIB-0009', 'rented'),
(10, 6, 'LIB-0010', 'available'),
(11, 7, 'LIB-0011', 'available'),
(12, 7, 'LIB-0012', 'available'),
(13, 7, 'LIB-0013', 'available'),
(14, 8, 'LIB-0014', 'available'),
(15, 8, 'LIB-0015', 'available'),
(16, 9, 'LIB-0016', 'available'),
(17, 9, 'LIB-0017', 'reserved'),
(18, 10, 'LIB-0018', 'available'),
(19, 11, 'LIB-0019', 'available'),
(20, 12, 'LIB-0020', 'reserved'),
(21, 12, 'LIB-0021', 'available'),
(22, 13, 'LIB-0022', 'rented'),
(23, 13, 'LIB-0023', 'available');

INSERT INTO reservation (reservation_id, member_id, copy_id, created_at, expires_at, status) VALUES
(1, 1, 20, NOW() - INTERVAL 3 HOUR, NOW() + INTERVAL 21 HOUR, 'active'),
(2, 1, 1, NOW() - INTERVAL 2 DAY - INTERVAL 5 HOUR, NOW() + INTERVAL 19 HOUR - INTERVAL 2 DAY, 'picked_up'),
(3, 1, 11, NOW() - INTERVAL 21 DAY, NOW() - INTERVAL 20 DAY, 'picked_up'),
(4, 2, 9, NOW() - INTERVAL 10 DAY, NOW() - INTERVAL 9 DAY, 'picked_up'),
(5, 2, 16, NOW() - INTERVAL 31 DAY, NOW() - INTERVAL 30 DAY, 'picked_up'),
(6, 2, 19, NOW() - INTERVAL 3 DAY, NOW() - INTERVAL 2 DAY, 'expired'),
(7, 3, 5, NOW() - INTERVAL 6 DAY, NOW() - INTERVAL 5 DAY, 'picked_up'),
(8, 3, 7, NOW() - INTERVAL 11 DAY, NOW() - INTERVAL 10 DAY, 'picked_up'),
(9, 4, 22, NOW() - INTERVAL 7 DAY, NOW() - INTERVAL 6 DAY, 'picked_up'),
(10, 4, 8, NOW() - INTERVAL 1 HOUR, NOW() + INTERVAL 23 HOUR, 'active'),
(11, 4, 18, NOW() - INTERVAL 12 DAY, NOW() - INTERVAL 11 DAY, 'cancelled'),
(12, 5, 3, NOW() - INTERVAL 26 DAY, NOW() - INTERVAL 25 DAY, 'picked_up'),
(13, 5, 14, NOW() - INTERVAL 24 DAY, NOW() - INTERVAL 23 DAY, 'picked_up'),
(14, 5, 17, NOW() - INTERVAL 22 HOUR, NOW() + INTERVAL 2 HOUR, 'active');

INSERT INTO rental (rental_id, reservation_id, issued_by, rented_at, due_at, returned_at, received_by, fine) VALUES
(1, 2, 2, NOW() - INTERVAL 2 DAY, NOW() + INTERVAL 5 DAY, NULL, NULL, 0),
(2, 3, 2, NOW() - INTERVAL 20 DAY - INTERVAL 18 HOUR, NOW() - INTERVAL 13 DAY - INTERVAL 18 HOUR, NOW() - INTERVAL 14 DAY, 3, 0),
(3, 4, 3, NOW() - INTERVAL 9 DAY + INTERVAL 1 HOUR, NOW() - INTERVAL 2 DAY + INTERVAL 1 HOUR, NULL, NULL, 0),
(4, 5, 2, NOW() - INTERVAL 30 DAY, NOW() - INTERVAL 23 DAY, NOW() - INTERVAL 20 DAY, 2, 12000),
(5, 7, 3, NOW() - INTERVAL 5 DAY, NOW() + INTERVAL 2 DAY, NULL, NULL, 0),
(6, 8, 2, NOW() - INTERVAL 10 DAY, NOW() + INTERVAL 4 DAY, NULL, NULL, 0),
(7, 9, 3, NOW() - INTERVAL 6 DAY, NOW() + INTERVAL 1 DAY, NULL, NULL, 0),
(8, 12, 2, NOW() - INTERVAL 25 DAY, NOW() - INTERVAL 18 DAY, NOW() - INTERVAL 19 DAY, 2, 0),
(9, 13, 3, NOW() - INTERVAL 23 DAY, NOW() - INTERVAL 16 DAY, NOW() - INTERVAL 6 DAY, 3, 40000);

INSERT INTO extension_request (rental_id, reason, requested_at, status, decided_by, decided_at) VALUES
(5, 'Курсын ажлаа дуусгахад 1 долоо хоног нэмж хэрэгтэй байна.', NOW() - INTERVAL 4 HOUR, 'pending', NULL, NULL),
(6, 'Төсөл хийж байгаа тул загваруудыг дахин үзэх шаардлагатай.', NOW() - INTERVAL 5 DAY, 'approved', 2, NOW() - INTERVAL 4 DAY),
(7, 'Дүүдээ уншиж өгч дуусаагүй байна.', NOW() - INTERVAL 2 DAY, 'rejected', 3, NOW() - INTERVAL 1 DAY);

INSERT INTO account_transaction (member_id, amount, type, rental_id, created_at) VALUES
(1, 50000, 'bonus', NULL, NOW() - INTERVAL 40 DAY),
(2, 50000, 'bonus', NULL, NOW() - INTERVAL 34 DAY),
(3, 50000, 'bonus', NULL, NOW() - INTERVAL 31 DAY),
(4, 50000, 'bonus', NULL, NOW() - INTERVAL 28 DAY),
(5, 50000, 'bonus', NULL, NOW() - INTERVAL 25 DAY),
(1, -3500, 'rent', 1, NOW() - INTERVAL 2 DAY),
(1, -3500, 'rent', 2, NOW() - INTERVAL 20 DAY - INTERVAL 18 HOUR),
(2, -3500, 'rent', 3, NOW() - INTERVAL 9 DAY + INTERVAL 1 HOUR),
(2, -3500, 'rent', 4, NOW() - INTERVAL 30 DAY),
(2, -12000, 'fine', 4, NOW() - INTERVAL 20 DAY),
(3, -3500, 'rent', 5, NOW() - INTERVAL 5 DAY),
(3, -3500, 'rent', 6, NOW() - INTERVAL 10 DAY),
(4, -3500, 'rent', 7, NOW() - INTERVAL 6 DAY),
(5, -3500, 'rent', 8, NOW() - INTERVAL 25 DAY),
(5, -3500, 'rent', 9, NOW() - INTERVAL 23 DAY),
(5, -40000, 'fine', 9, NOW() - INTERVAL 6 DAY);

INSERT INTO notification (member_id, for_staff, message, link, created_at) VALUES
(NULL, 1, 'Шинэ захиалга R000001: Номин - "Atomic Habits"', 'index.php?r=desk&q=R000001', NOW() - INTERVAL 3 HOUR),
(NULL, 1, 'Сунгах хүсэлт: Сарангэрэл - "Introduction to Algorithms"', 'index.php?r=requests', NOW() - INTERVAL 4 HOUR),
(NULL, 1, 'Шинэ захиалга R000010: Тэмүүлэн - "A Brief History of Time"', 'index.php?r=desk&q=R000010', NOW() - INTERVAL 1 HOUR),
(NULL, 1, 'Шинэ захиалга R000014: Энхжин - "Pride and Prejudice"', 'index.php?r=desk&q=R000014', NOW() - INTERVAL 22 HOUR),
(1, 0, '"Clean Code" номыг түрээслэлээ. Данснаас 3,500₮ хасагдлаа.', 'index.php?r=account', NOW() - INTERVAL 2 DAY),
(2, 0, 'Захиалга R000006 ("Everything I Never Told You") хугацаандаа аваагүй тул цуцлагдлаа.', 'index.php?r=account', NOW() - INTERVAL 2 DAY),
(3, 0, '"Head First Design Patterns" номын сунгах хүсэлтийг ЗӨВШӨӨРЛӨӨ. Буцаах хугацаа 7 хоногоор сунгагдлаа.', 'index.php?r=account', NOW() - INTERVAL 4 DAY),
(4, 0, '"Бяцхан ханхүү" номын сунгах хүсэлтийг татгалзлаа.', 'index.php?r=account', NOW() - INTERVAL 1 DAY),
(5, 0, '"To Kill a Mockingbird" номыг буцааж хүлээн авлаа. 10 хоног хоцорсон тул 40,000₮ торгууль данснаас хасагдлаа.', 'index.php?r=account', NOW() - INTERVAL 6 DAY);

DELETE FROM staff_seen;
INSERT INTO staff_seen (staff_id, last_notification_id) SELECT staff_id, (SELECT MAX(notification_id) FROM notification) FROM staff;
DELETE FROM member_seen;
INSERT INTO member_seen (member_id, last_notification_id) SELECT member_id, (SELECT MAX(notification_id) FROM notification) FROM member;
