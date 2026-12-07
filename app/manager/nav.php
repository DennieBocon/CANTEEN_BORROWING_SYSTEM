<h2>CANTEEN MONEY BORROWING SYSTEM</h2>
<p>
    <a href="index.php">Dashboard</a> |
    <a href="students.php">Students</a> |
    <a href="borrow.php">Borrow Money</a> |
    <a href="loans.php">Loans</a> |
    <a href="balances.php">Student Balances</a> |
    <a href="../auth/signout.php">Sign Out</a>
</p>
<hr>

<?php if (isset($_SESSION['alert'])): ?>
    <script>
        alert(<?= json_encode($_SESSION['alert']) ?>);
    </script>
    <?php unset($_SESSION['alert']); ?>
<?php endif; ?>
