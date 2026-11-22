CREATE TABLE IF NOT EXISTS employee (
    employeeid INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(20),
    email      VARCHAR(50) UNIQUE,
    pass       VARCHAR(32)
);

INSERT INTO employee (name, email, pass) VALUES
    ('Admin', 'admin@test.mn', MD5('admin123')),
    ('Bat',   'bat@test.mn',   MD5('bat123')),
    ('Sara',  'sara@test.mn',  MD5('sara123'));
