<?php
require_once __DIR__ . '/../../config/config.php';

requireRole('manager');

// Unpaid first, then newest
$loans = $pdo->query("
    SELECT l.loan_id, s.student_id, s.student_number, s.student_name, l.loan_amount,
           l.loan_date, l.loan_paid_date, l.loan_status
    FROM loans l
    JOIN students s ON s.student_id = l.student_id
    ORDER BY l.loan_status ASC, l.loan_date DESC, l.loan_id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loans</title>
</head>
<body>
    <?php include __DIR__ . '/nav.php'; ?>

    <h1>Loans</h1>

    <table border="1" cellpadding="5">
        <tr>
            <th>Student No.</th>
            <th>Name</th>
            <th>Amount</th>
            <th>Date Borrowed</th>
            <th>Date Paid</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php foreach ($loans as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['student_number']) ?></td>
            <td><a href="profile.php?id=<?= (int) $row['student_id'] ?>"><?= htmlspecialchars($row['student_name']) ?></a></td>
            <td><?= number_format((float) $row['loan_amount'], 2) ?></td>
            <td><?= htmlspecialchars($row['loan_date']) ?></td>
            <td><?= htmlspecialchars((string) $row['loan_paid_date']) ?></td>
            <td><?= htmlspecialchars($row['loan_status']) ?></td>
            <td>
                <?php if ($row['loan_status'] === 'Unpaid'): ?>
                    <a href="pay.php?id=<?= (int) $row['loan_id'] ?>"
                       onclick="return confirm('Mark this loan as paid?');">Mark as Paid</a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
