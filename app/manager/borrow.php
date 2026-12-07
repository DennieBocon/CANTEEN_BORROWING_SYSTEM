<?php
require_once __DIR__ . '/../../config/config.php';

requireRole('manager');

$actorId = $_SESSION['user_id'];
$actorEmail = $_SESSION['user_email'];

$mode = 'form';      // "form" = choose student + amount, "confirm" = confirmation page
$student_id = 0;
$amount = 0;
$student_name = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $step       = $_POST['step'] ?? 'review';
    $student_id = (int) ($_POST['student_id'] ?? 0);
    $amount     = round((float) ($_POST['amount'] ?? 0), 2);
    $error      = '';
    $found      = false;

    if ($student_id > 0) {
        $stmt = $pdo->prepare("SELECT student_name FROM students WHERE student_id = ?");
        $stmt->execute([$student_id]);
        $found = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    if (!$found) {
        $error = 'Please choose a student.';
    } elseif ($amount <= 0) {
        $error = 'Amount must be greater than 0.';
    } elseif ($amount > 100000) {
        $error = 'Amount is too large.';
    } elseif (studentHasUnpaidLoan($pdo, $student_id)) {
        // THE RULE: cannot borrow again if the old loan is unpaid
        $error = 'DENIED: ' . $found['student_name'] .
                 ' still has an unpaid loan. Pay it first before borrowing again.';
    }

    if ($error !== '') {

        logActivity($pdo, $actorId, $actorEmail, 'loan_create', 'failed');
        $_SESSION['alert'] = $error;

        header('Location: borrow.php');
        exit;
    }

    $student_name = $found['student_name'];

    if ($step === 'save') {

        $stmt = $pdo->prepare("
            INSERT INTO loans (student_id, loan_amount, loan_date, loan_status)
            VALUES (?, ?, NOW(), 'Unpaid')
        ");
        $stmt->execute([$student_id, $amount]);

        logActivity($pdo, $actorId, $actorEmail, 'loan_create', 'success');

        $_SESSION['alert'] = 'Loan of ' . number_format($amount, 2) .
                             ' recorded for ' . $student_name . '.';

        header('Location: loans.php');
        exit;
    }

    // step = review -> show the confirmation page
    $mode = 'confirm';
}

$students = $pdo->query("
    SELECT student_id, student_number, student_name
    FROM students
    ORDER BY student_name
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrow Money</title>
</head>
<body>
    <?php include __DIR__ . '/nav.php'; ?>

    <h1>Borrow Money</h1>

    <?php if ($mode === 'confirm'): ?>

        <h3>Please confirm</h3>
        <p>Student: <b><?= htmlspecialchars($student_name) ?></b></p>
        <p>Amount: <b><?= number_format($amount, 2) ?></b></p>

        <form method="post">
            <input type="hidden" name="step" value="save">
            <input type="hidden" name="student_id" value="<?= (int) $student_id ?>">
            <input type="hidden" name="amount" value="<?= htmlspecialchars((string) $amount) ?>">
            <button type="submit">Confirm</button>
            <a href="borrow.php">Cancel</a>
        </form>

    <?php else: ?>

        <form method="post">
            <input type="hidden" name="step" value="review">
            Student:
            <select name="student_id" required>
                <option value="">-- choose student --</option>
                <?php foreach ($students as $s): ?>
                    <option value="<?= (int) $s['student_id'] ?>">
                        <?= htmlspecialchars($s['student_number'] . ' - ' . $s['student_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <br><br>
            Amount: <input type="number" name="amount" step="0.01" min="1" required>
            <br><br>
            <button type="submit">Next</button>
        </form>

    <?php endif; ?>
</body>
</html>
