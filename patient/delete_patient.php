<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: ../login.php"); exit(); }
require '../config/db.php';

if (isset($_GET['id'])) {
    $patient_id = intval($_GET['id']);
    
    $stmt = $conn->prepare("DELETE FROM patient WHERE patient_id = ?");
    $stmt->bind_param("i", $patient_id);
    
    if ($stmt->execute()) {
        header("Location: view_patient.php?msg=deleted");
    } else {
        echo "<script>alert('Cannot delete patient because they have existing reports/bills.'); window.location.href='view_patient.php';</script>";
    }
} else {
    header("Location: view_patient.php");
}
?>