<?php
require __DIR__.'/../includes/auth.php';
requireRole(['admin']);
require __DIR__.'/../dbconnect.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    mysqli_query($con, "DELETE FROM users WHERE userID = $id");
    header('Location: users.php');
    exit;
}
header('Location: users.php');
?>

