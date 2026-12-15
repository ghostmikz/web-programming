CREATE TABLE IF NOT EXISTS product (
    productid  INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(50),
    price      INT,
    stock      INT
);

CREATE TABLE IF NOT EXISTS orders (
    orderid     INT AUTO_INCREMENT PRIMARY KEY,
    total       INT,
    status      VARCHAR(10) DEFAULT 'NEW',
    invoice_id  VARCHAR(50),
    qr_image    MEDIUMTEXT,
    bank_urls   MEDIUMTEXT,
    created     DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS order_item (
    itemid     INT AUTO_INCREMENT PRIMARY KEY,
    orderid    INT,
    productid  INT,
    qty        INT
);

INSERT INTO product (name, price, stock) VALUES
    ('Ном', 15000, 10),
    ('Дэвтэр', 2500, 25),
    ('Үзэг', 1000, 40),
    ('Харандаа', 500, 50),
    ('Цүнх', 45000, 5),
    ('Усны сав', 12000, 0);
