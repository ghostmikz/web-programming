DROP DATABASE IF EXISTS online_library;
CREATE DATABASE online_library CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE online_library;

CREATE TABLE staff (
    staff_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('worker', 'manager') NOT NULL DEFAULT 'worker',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE member (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    last_name VARCHAR(50) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    register_no CHAR(10) NOT NULL UNIQUE,
    phone CHAR(8) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    address VARCHAR(255) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    balance INT NOT NULL DEFAULT 0,
    is_verified TINYINT(1) NOT NULL DEFAULT 0,
    verify_token CHAR(64) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE category (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE author (
    author_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE book (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(13) NOT NULL UNIQUE,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    category_id INT NOT NULL,
    publisher VARCHAR(100) NOT NULL,
    published_year SMALLINT NOT NULL,
    cover VARCHAR(64) NULL,
    FOREIGN KEY (category_id) REFERENCES category(category_id),
    FULLTEXT KEY ft_book (title, description)
) ENGINE=InnoDB;

CREATE TABLE book_author (
    book_id INT NOT NULL,
    author_id INT NOT NULL,
    PRIMARY KEY (book_id, author_id),
    FOREIGN KEY (book_id) REFERENCES book(book_id) ON DELETE CASCADE,
    FOREIGN KEY (author_id) REFERENCES author(author_id)
) ENGINE=InnoDB;

CREATE TABLE book_copy (
    copy_id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    barcode VARCHAR(20) NOT NULL UNIQUE,
    status ENUM('available', 'reserved', 'rented', 'removed') NOT NULL DEFAULT 'available',
    FOREIGN KEY (book_id) REFERENCES book(book_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE reservation (
    reservation_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    copy_id INT NOT NULL,
    created_at DATETIME NOT NULL,
    expires_at DATETIME NOT NULL,
    status ENUM('active', 'picked_up', 'expired', 'cancelled') NOT NULL DEFAULT 'active',
    FOREIGN KEY (member_id) REFERENCES member(member_id),
    FOREIGN KEY (copy_id) REFERENCES book_copy(copy_id) ON DELETE CASCADE,
    KEY idx_res_status (status, expires_at)
) ENGINE=InnoDB;

CREATE TABLE rental (
    rental_id INT AUTO_INCREMENT PRIMARY KEY,
    reservation_id INT NOT NULL UNIQUE,
    issued_by INT NOT NULL,
    rented_at DATETIME NOT NULL,
    due_at DATETIME NOT NULL,
    returned_at DATETIME NULL,
    received_by INT NULL,
    fine INT NOT NULL DEFAULT 0,
    FOREIGN KEY (reservation_id) REFERENCES reservation(reservation_id) ON DELETE CASCADE,
    FOREIGN KEY (issued_by) REFERENCES staff(staff_id),
    FOREIGN KEY (received_by) REFERENCES staff(staff_id)
) ENGINE=InnoDB;

CREATE TABLE extension_request (
    request_id INT AUTO_INCREMENT PRIMARY KEY,
    rental_id INT NOT NULL UNIQUE,
    reason VARCHAR(255) NOT NULL,
    requested_at DATETIME NOT NULL,
    status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    decided_by INT NULL,
    decided_at DATETIME NULL,
    FOREIGN KEY (rental_id) REFERENCES rental(rental_id) ON DELETE CASCADE,
    FOREIGN KEY (decided_by) REFERENCES staff(staff_id)
) ENGINE=InnoDB;

CREATE TABLE account_transaction (
    transaction_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    amount INT NOT NULL,
    type ENUM('bonus', 'rent', 'fine', 'topup') NOT NULL,
    rental_id INT NULL,
    staff_id INT NULL,
    created_at DATETIME NOT NULL,
    FOREIGN KEY (member_id) REFERENCES member(member_id),
    FOREIGN KEY (rental_id) REFERENCES rental(rental_id) ON DELETE SET NULL,
    FOREIGN KEY (staff_id) REFERENCES staff(staff_id)
) ENGINE=InnoDB;

CREATE TABLE notification (
    notification_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NULL,
    for_staff TINYINT(1) NOT NULL DEFAULT 0,
    message VARCHAR(255) NOT NULL,
    link VARCHAR(120) NOT NULL DEFAULT '',
    created_at DATETIME NOT NULL,
    FOREIGN KEY (member_id) REFERENCES member(member_id) ON DELETE CASCADE,
    KEY idx_notify (for_staff, member_id, notification_id)
) ENGINE=InnoDB;

CREATE TABLE staff_seen (
    staff_id INT PRIMARY KEY,
    last_notification_id INT NOT NULL DEFAULT 0,
    FOREIGN KEY (staff_id) REFERENCES staff(staff_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE member_seen (
    member_id INT PRIMARY KEY,
    last_notification_id INT NOT NULL DEFAULT 0,
    FOREIGN KEY (member_id) REFERENCES member(member_id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO staff (full_name, email, password_hash, role) VALUES
('Б. Энхтуяа', 'manager@library.mn', '$2y$10$lpniXaGvpUGQbzWdc6aeqOHnXGQ012tekoDpxEKxliVmsKNt0cKOm', 'manager'),
('Д. Батбаяр', 'worker@library.mn', '$2y$10$fWXx03MAMfaFdMp7Skmm6uvuIUA3mlacU5.sfBOz7LCINTJRpnUAi', 'worker');

INSERT INTO member (last_name, first_name, register_no, phone, email, address, password_hash, balance, is_verified) VALUES
('Ганбат', 'Номин', 'УБ99010112', '99112233', 'nomin@example.com', 'Улаанбаатар, СБД, 1-р хороо', '$2y$10$7YWedeADAyHkZfRGC1ixI.dDAvsVtDuPLq.Dli6AiNdnHqzEItDm.', 50000, 1);

INSERT INTO account_transaction (member_id, amount, type, created_at) VALUES (1, 50000, 'bonus', NOW());

INSERT INTO category (name) VALUES ('Уран зохиол'), ('Түүх'), ('Шинжлэх ухаан'), ('Програмчлал'), ('Хүүхдийн'), ('Өөрийгөө хөгжүүлэх'),
('Сэтгэл зүй'), ('Бизнес'), ('Эдийн засаг'), ('Урлаг'), ('Аялал'), ('Эрүүл мэнд'), ('Хэл сурах'), ('Гүн ухаан'), ('Яруу найраг'), ('Шинжлэх ухааны уран зөгнөл');

INSERT INTO staff_seen (staff_id, last_notification_id) VALUES (1, 0), (2, 0);
INSERT INTO member_seen (member_id, last_notification_id) VALUES (1, 0);
