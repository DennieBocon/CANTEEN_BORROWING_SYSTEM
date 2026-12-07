<?php
require_once __DIR__ . '/../../config/config.php';

requireRole('manager');

// Only students who still have an unpaid balance
$balances = getStudentsWithBalance($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Balances</title>
</head>
<body>
    <?php include __DIR__ . '/nav.php'; ?>

    <h1>Students With Balance</h1>
    <p>These students still have unpaid money and cannot borrow again until they pay.</p>

    <table border="1" cellpadding="5">
        <tr>
            <th>Student No.</th>
            <th>Name</th>
            <th>Course</th>
            <th>Balance</th>
            <th>Borrowed On</th>
            <th>Profile</th>
        </tr>
        <?php foreach ($balances as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['student_number']) ?></td>
            <td><?= htmlspecialchars($row['student_name']) ?></td>
            <td><?= htmlspecialchars((string) $row['student_course']) ?></td>
            <td><?= number_format((float) $row['balance'], 2) ?></td>
            <td><?= htmlspecialchars($row['borrowed_on']) ?></td>
            <td><a href="profile.php?id=<?= (int) $row['student_id'] ?>">View Profile</a></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <?php if (empty($balances)): ?>
        <p>No student has a balance. Everyone is paid up!</p>
    <?php endif; ?>
</body>
</html>
