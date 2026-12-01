-- Цэвэр туршилтын өгөгдөл (pet хүснэгт)
TRUNCATE TABLE pet;

INSERT INTO pet (name, owner, type, gender, birth, death) VALUES
    ('Fluffy',   'Harold', 'Cat',     'f', '2019-02-04', NULL),
    ('Claws',    'Gwen',   'Cat',     'm', '2020-03-17', NULL),
    ('Buffy',    'Harold', 'Dog',     'f', '2018-05-13', NULL),
    ('Fang',     'Benny',  'Dog',     'm', '2017-08-27', NULL),
    ('Bowser',   'Diane',  'Dog',     'm', '2016-08-31', '2024-07-29'),
    ('Chirpy',   'Gwen',   'Bird',    'f', '2021-09-11', NULL),
    ('Whistler', 'Gwen',   'Bird',    'm', '2022-12-09', NULL),
    ('Slim',     'Benny',  'Snake',   'm', '2023-04-29', NULL),
    ('Buffball', 'Diane',  'Hamster', 'f', '2024-03-30', NULL),
    ('Бантан',   'Бат',    'Dog',     'm', '2021-06-01', NULL),
    ('Мишээл',   'Сараа',  'Cat',     'f', '2022-10-15', NULL);
