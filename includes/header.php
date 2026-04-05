<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$base_url = "http://localhost/local-lab-management-system/";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Local Diagnostic Lab Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style.css">
    <script src="<?php echo $base_url; ?>assets/js/search.js" defer></script>
</head>
<body>

<?php if (isset($_SESSION['admin_id'])): ?>
    <nav class="glass-navbar">
        <div class="nav-brand">🩺 Lab System</div>
        <div class="nav-links">
            <a href="<?php echo $base_url; ?>dashboard.php">Dashboard</a>
            <a href="<?php echo $base_url; ?>patient/view_patient.php">Patients</a>
            <a href="<?php echo $base_url; ?>test/view_test.php">Tests</a>
            <a href="<?php echo $base_url; ?>sample/view_sample.php">Samples</a>
            <a href="<?php echo $base_url; ?>report/view_report.php">Reports</a>
            <a href="<?php echo $base_url; ?>billing/view_bill.php">Billing</a>
            <input type="text" id="tableSearch" placeholder="🔍 Live Search..." style="margin-left: 20px; padding: 6px 12px; border: 1px solid #cbd5e0; border-radius: 20px; outline: none; background: #fff; width: 200px;">
            <a href="<?php echo $base_url; ?>logout.php" class="btn btn-danger btn-sm" style="margin-left: 20px;">Logout</a>
        </div>
    </nav>
<?php endif; ?>

<main class="main-content">
