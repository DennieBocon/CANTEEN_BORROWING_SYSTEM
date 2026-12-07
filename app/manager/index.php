<?php
require_once __DIR__ . '/../../config/config.php';

requireRole('manager');

$total_students = (int) $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();

$with_balance = (int) $pdo->query("
    SELECT COUNT(DISTINCT student_id) FROM loans WHERE loan_status = 'Unpaid'
")->fetchColumn();

$outstanding = $pdo->query("
    SELECT COALESCE(SUM(loan_amount), 0) FROM loans WHERE loan_status = 'Unpaid'
")->fetchColumn();

$total_lent = $pdo->query("
    SELECT COALESCE(SUM(loan_amount), 0) FROM loans
")->fetchColumn();

$total_paid = $pdo->query("
    SELECT COALESCE(SUM(loan_amount), 0) FROM loans WHERE loan_status = 'Paid'
")->fetchColumn();

$recent = $pdo->query("
    SELECT l.loan_id, s.student_name, l.loan_amount, l.loan_date, l.loan_status
    FROM loans l
    JOIN students s ON s.student_id = l.student_id
    ORDER BY l.loan_date DESC, l.loan_id DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Canteen Money Borrowing System</title>
</head>
<body>
    <?php include __DIR__ . '/nav.php'; ?>

    <h1>Dashboard</h1>

    <table border="1" cellpadding="8">
        <tr>
            <th>Total Students</th>
            <th>Students With Balance</th>
            <th>Total Unpaid Balance</th>
            <th>Total Money Lent</th>
            <th>Total Paid Back</th>
        </tr>
        <tr align="center">
            <td><?= $total_students ?></td>
            <td><?= $with_balance ?></td>
            <td><?= number_format((float) $outstanding, 2) ?></td>
            <td><?= number_format((float) $total_lent, 2) ?></td>
            <td><?= number_format((float) $total_paid, 2) ?></td>
        </tr>
    </table>

    <h3>Recent Loans</h3>
    <table border="1" cellpadding="5">
        <tr>
            <th>Student</th>
            <th>Amount</th>
            <th>Date Borrowed</th>
            <th>Status</th>
        </tr>
        <?php foreach ($recent as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['student_name']) ?></td>
            <td><?= number_format((float) $row['loan_amount'], 2) ?></td>
            <td><?= htmlspecialchars($row['loan_date']) ?></td>
            <td><?= htmlspecialchars($row['loan_status']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
