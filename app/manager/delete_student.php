<?php
require_once __DIR__ . '/../../config/config.php';

requireRole('manager');

$actorId = $_SESSION['user_id'];
$actorEmail = $_SESSION['user_email'];

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$msg = 'Student not found.';

if ($id > 0) {

    $stmt = $pdo->prepare("SELECT student_id FROM students WHERE student_id = ?");
    $stmt->execute([$id]);

    if ($stmt->fetch()) {

        // Cannot delete a student who still has an unpaid loan
        if (studentHasUnpaidLoan($pdo, $id)) {

            $msg = 'Cannot delete: this student still has an unpaid loan.';
            logActivity($pdo, $actorId, $actorEmail, 'student_delete', 'failed');

        } else {

            $stmt = $pdo->prepare("DELETE FROM students WHERE student_id = ?");
            $stmt->execute([$id]);

            $msg = 'Student deleted.';
            logActivity($pdo, $actorId, $actorEmail, 'student_delete', 'success');
        }
    }
}

$_SESSION['alert'] = $msg;
header('Location: students.php');
exit;
