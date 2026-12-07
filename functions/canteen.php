<?php

// CANTEEN MONEY BORROWING SYSTEM - helper functions
// Rule: a student cannot borrow again while an old loan is still Unpaid.

// Does this student still have an unpaid loan?
function studentHasUnpaidLoan($pdo, $student_id) {
    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM loans
        WHERE student_id = ?
          AND loan_status = 'Unpaid'
    ");

    $stmt->execute([(int) $student_id]);

    return (int) $stmt->fetchColumn() > 0;
}

// Total unpaid money of one student
function getStudentBalance($pdo, $student_id) {
    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(loan_amount), 0)
        FROM loans
        WHERE student_id = ?
          AND loan_status = 'Unpaid'
    ");

    $stmt->execute([(int) $student_id]);

    return $stmt->fetchColumn();
}

// All students who still have a balance
function getStudentsWithBalance($pdo) {
    $stmt = $pdo->query("
        SELECT
            students.student_id,
            students.student_number,
            students.student_name,
            students.student_course,
            SUM(loans.loan_amount) AS balance,
            MIN(loans.loan_date) AS borrowed_on
        FROM students
        INNER JOIN loans
            ON loans.student_id = students.student_id
           AND loans.loan_status = 'Unpaid'
        GROUP BY students.student_id
        ORDER BY students.student_name ASC
    ");

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// One student's profile: info + balance + loan history (null if not found)
function getStudentProfile($pdo, $student_id) {
    $stmt = $pdo->prepare("
        SELECT *
        FROM students
        WHERE student_id = ?
    ");

    $stmt->execute([(int) $student_id]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$student) {
        return null;
    }

    $stmt = $pdo->prepare("
        SELECT loan_amount, loan_date, loan_paid_date, loan_status
        FROM loans
        WHERE student_id = ?
        ORDER BY loan_date DESC, loan_id DESC
    ");

    $stmt->execute([(int) $student_id]);

    return [
        'student' => $student,
        'balance' => getStudentBalance($pdo, $student_id),
        'history' => $stmt->fetchAll(PDO::FETCH_ASSOC)
    ];
}

?>
