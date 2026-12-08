CREATE TABLE students (
    student_id     INT AUTO_INCREMENT PRIMARY KEY,
    student_number VARCHAR(20)  NOT NULL UNIQUE,
    name           VARCHAR(100) NOT NULL,
    course         VARCHAR(50),
    date_created   DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE loans (
    loan_id        INT AUTO_INCREMENT PRIMARY KEY,
    student_id     INT NOT NULL,
    amount         DECIMAL(10,2) NOT NULL,
    date_borrowed  DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_paid      DATETIME NULL,
    status         ENUM('Unpaid','Paid') DEFAULT 'Unpaid',
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
);

INSERT INTO students (student_number, name, course) VALUES
('2026-001', 'DENNIES BOCON', 'BSIT'),
('2026-002', 'ODESSA DANIEL', 'BSIT');

INSERT INTO loans (student_id, amount) VALUES (2, 35.00);