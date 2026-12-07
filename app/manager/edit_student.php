<?php
require_once __DIR__ . '/../../config/config.php';

requireRole('manager');

$actorId = $_SESSION['user_id'];
$actorEmail = $_SESSION['user_email'];

$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['student_id'] ?? 0);

// Save changes
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $number = trim($_POST['student_number'] ?? '');
    $name   = trim($_POST['name'] ?? '');
    $course = trim($_POST['course'] ?? '');

    if ($number === '' || $name === '') {

        $_SESSION['alert'] = 'Student number and name are required.';

    } else {

        try {
            $stmt = $pdo->prepare("
                UPDATE students
                SET student_number = ?, student_name = ?, student_course = ?
                WHERE student_id = ?
            ");
            $stmt->execute([$number, $name, $course === '' ? null : $course, $id]);

            logActivity($pdo, $actorId, $actorEmail, 'student_update', 'success');
            $_SESSION['alert'] = 'Student updated.';

            header('Location: students.php');
            exit;

        } catch (PDOException $e) {

            logActivity($pdo, $actorId, $actorEmail, 'student_update', 'failed');
            $_SESSION['alert'] = $e->getCode() === '23000'
                ? 'Error: that student number already exists.'
                : 'Could not update the student.';
        }
    }
}

// Load the student
$stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
</head>
<body>
    <?php include __DIR__ . '/nav.php'; ?>

    <h1>Edit Student</h1>

    <?php if (!$student): ?>
        <p>Student not found.</p>
    <?php else: ?>
        <form method="post">
            <input type="hidden" name="student_id" value="<?= (int) $student['student_id'] ?>">
            Student Number: <input type="text" name="student_number" value="<?= htmlspecialchars($student['student_number']) ?>" required><br><br>
            Name: <input type="text" name="name" value="<?= htmlspecialchars($student['student_name']) ?>" required><br><br>
            Course: <input type="text" name="course" value="<?= htmlspecialchars((string) $student['student_course']) ?>"><br><br>
            <button type="submit">Save Changes</button>
            <a href="students.php">Cancel</a>
        </form>
    <?php endif; ?>
</body>
</html>
