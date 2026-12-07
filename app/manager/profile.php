<?php
require_once __DIR__ . '/../../config/config.php';

requireRole('manager');

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$profile = getStudentProfile($pdo, $id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile</title>
</head>
<body>
    <?php include __DIR__ . '/nav.php'; ?>

    <h1>Student Profile</h1>

    <?php if (!$profile): ?>

        <p>Student not found.</p>

    <?php else: ?>

        <p>Student No.: <b><?= htmlspecialchars($profile['student']['student_number']) ?></b></p>
        <p>Name: <b><?= htmlspecialchars($profile['student']['student_name']) ?></b></p>
        <p>Course: <b><?= htmlspecialchars((string) $profile['student']['student_course']) ?></b></p>
        <p>Date Created: <b><?= htmlspecialchars($profile['student']['student_created_at']) ?></b></p>

        <h2>Balance: <?= number_format((float) $profile['balance'], 2) ?></h2>

        <?php if ((float) $profile['balance'] > 0): ?>
            <p><b>Unpaid balance. This student cannot borrow again until it is paid.</b></p>
        <?php else: ?>
            <p><b>No balance. This student can borrow money.</b></p>
        <?php endif; ?>

        <h3>Loan History</h3>
        <table border="1" cellpadding="5">
            <tr>
                <th>Amount</th>
                <th>Date Borrowed</th>
                <th>Date Paid</th>
                <th>Status</th>
            </tr>
            <?php foreach ($profile['history'] as $row): ?>
            <tr>
                <td><?= number_format((float) $row['loan_amount'], 2) ?></td>
                <td><?= htmlspecialchars($row['loan_date']) ?></td>
                <td><?= htmlspecialchars((string) $row['loan_paid_date']) ?></td>
                <td><?= htmlspecialchars($row['loan_status']) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

    <?php endif; ?>
</body>
</html>
