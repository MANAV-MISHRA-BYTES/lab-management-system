<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: ../login.php"); exit(); }
require '../config/db.php';

if (isset($_GET['id'])) {
    $test_id = intval($_GET['id']);
    
    $stmt = $conn->prepare("DELETE FROM test WHERE test_id = ?");
    $stmt->bind_param("i", $test_id);
    
    if ($stmt->execute()) {
        header("Location: view_test.php?msg=deleted");
    } else {
        echo "<script>alert('Cannot delete test because it is linked to samples/reports.'); window.location.href='view_test.php';</script>";
    }
} else {
    header("Location: view_test.php");
}
?>
