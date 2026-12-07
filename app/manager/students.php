<?php
require_once __DIR__ . '/../../config/config.php';

requireRole('manager');

$actorId = $_SESSION['user_id'];
$actorEmail = $_SESSION['user_email'];

// Add student
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $number = trim($_POST['student_number'] ?? '');
    $name   = trim($_POST['name'] ?? '');
    $course = trim($_POST['course'] ?? '');

    if ($number === '' || $name === '') {

        $_SESSION['alert'] = 'Student number and name are required.';

    } else {

        try {
            $stmt = $pdo->prepare("
                INSERT INTO students (student_number, student_name, student_course)
                VALUES (?, ?, ?)
            ");
            $stmt->execute([$number, $name, $course === '' ? null : $course]);

            logActivity($pdo, $actorId, $actorEmail, 'student_create', 'success');
            $_SESSION['alert'] = 'Student added.';

        } catch (PDOException $e) {

            logActivity($pdo, $actorId, $actorEmail, 'student_create', 'failed');
            $_SESSION['alert'] = $e->getCode() === '23000'
                ? 'Error: that student number already exists.'
                : 'Could not save the student.';
        }
    }

    header('Location: students.php');
    exit;
}

// Students + their unpaid balance
$students = $pdo->query("
    SELECT s.student_id, s.student_number, s.student_name, s.student_course, s.student_created_at,
           COALESCE(SUM(CASE WHEN l.loan_status = 'Unpaid' THEN l.loan_amount END), 0) AS balance
    FROM students s
    LEFT JOIN loans l ON l.student_id = s.student_id
    GROUP BY s.student_id
    ORDER BY s.student_name
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students</title>
</head>
<body>
    <?php include __DIR__ . '/nav.php'; ?>

    <h1>Students</h1>

    <h3>Add Student</h3>
    <form method="post">
        Student Number: <input type="text" name="student_number" required><br><br>
        Name: <input type="text" name="name" required><br><br>
        Course: <input type="text" name="course"><br><br>
        <button type="submit">Add Student</button>
    </form>

    <h3>Student List</h3>
    <table border="1" cellpadding="5">
        <tr>
            <th>Student No.</th>
            <th>Name</th>
            <th>Course</th>
            <th>Date Created</th>
            <th>Balance</th>
            <th>Action</th>
        </tr>
        <?php foreach ($students as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['student_number']) ?></td>
            <td><?= htmlspecialchars($row['student_name']) ?></td>
            <td><?= htmlspecialchars((string) $row['student_course']) ?></td>
            <td><?= htmlspecialchars($row['student_created_at']) ?></td>
            <td><?= number_format((float) $row['balance'], 2) ?></td>
            <td>
                <a href="profile.php?id=<?= (int) $row['student_id'] ?>">Profile</a> |
                <a href="edit_student.php?id=<?= (int) $row['student_id'] ?>">Edit</a> |
                <a href="delete_student.php?id=<?= (int) $row['student_id'] ?>"
                   onclick="return confirm('Delete this student and all of their loan records?');">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
