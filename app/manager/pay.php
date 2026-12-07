<?php
require_once __DIR__ . '/../../config/config.php';

requireRole('manager');

// "Return the book" = pay back the money
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {

    $stmt = $pdo->prepare("
        UPDATE loans
        SET loan_status = 'Paid', loan_paid_date = NOW()
        WHERE loan_id = ? AND loan_status = 'Unpaid'
    ");
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        logActivity($pdo, $_SESSION['user_id'], $_SESSION['user_email'], 'loan_paid', 'success');
        $_SESSION['alert'] = 'Loan marked as paid.';
    } else {
        $_SESSION['alert'] = 'Loan record not found or already paid.';
    }
}

header('Location: loans.php');
exit;
