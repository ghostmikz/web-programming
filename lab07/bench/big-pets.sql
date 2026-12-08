-- Ачааллын тестэд: pet хүснэгтэд 50000 мөр нэмнэ
-- Буцаах: /opt/lampp/bin/mysql -uroot webprogramming < pet.sql
SET SESSION max_recursive_iterations = 100000;

INSERT INTO pet (name, owner, type, gender, birth, death)
WITH RECURSIVE n AS (SELECT 1 AS i UNION ALL SELECT i + 1 FROM n WHERE i < 50000)
SELECT CONCAT('Pet', i),
       ELT(1 + i % 5, 'Harold', 'Gwen', 'Benny', 'Diane', 'Бат'),
       ELT(1 + i % 4, 'Cat', 'Dog', 'Bird', 'Hamster'),
       IF(i % 2 = 0, 'm', 'f'),
       DATE_ADD('2015-01-01', INTERVAL i % 3000 DAY),
       NULL
FROM n;
