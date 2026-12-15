CREATE TABLE IF NOT EXISTS simple_orders (
    orderid     INT AUTO_INCREMENT PRIMARY KEY,
    product     VARCHAR(50),
    amount      INT,
    invoice_id  VARCHAR(50),
    qr_image    MEDIUMTEXT,
    short_url   VARCHAR(100),
    status      VARCHAR(10) DEFAULT 'NEW',
    created     DATETIME DEFAULT CURRENT_TIMESTAMP
);
