-- Students who can borrow money
CREATE TABLE students (
    student_id     INT AUTO_INCREMENT PRIMARY KEY,
    student_number VARCHAR(20)  NOT NULL UNIQUE,
    name           VARCHAR(100) NOT NULL,
    course         VARCHAR(50),
    date_created   DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Every borrow record (like a library "borrowed books" record)
CREATE TABLE loans (
    loan_id        INT AUTO_INCREMENT PRIMARY KEY,
    student_id     INT NOT NULL,
    amount         DECIMAL(10,2) NOT NULL,
    date_borrowed  DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_paid      DATETIME NULL,
    status         ENUM('Unpaid','Paid') DEFAULT 'Unpaid',
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
);

-- Sample students (optional)
INSERT INTO students (student_number, name, course) VALUES
('2026-001', 'DENNIES BOCON', 'BSIT'),
('2026-002', 'ODESSA DANIEL', 'BSIT');

-- Sample loan (optional): Odessa still has a balance
INSERT INTO loans (student_id, amount) VALUES (2, 35.00);

-- Idugang kini sa database.sql (o i-run sa phpMyAdmin)
CREATE TABLE IF NOT EXISTS users (
    user_id       INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    date_created  DATETIME DEFAULT CURRENT_TIMESTAMP
);