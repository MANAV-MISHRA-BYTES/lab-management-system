<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'includes/header.php'; 
?>

<div class="glass-container">
    <h2>Welcome to Lab Management Dashboard</h2>
    <p style="text-align: center; color: #4a5568; margin-bottom: 40px; font-size: 1.1rem;">
        Select an administrative action from the menu below to manage your diagnostic center operations.
    </p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; text-align: center;">
        
        <div style="padding: 30px; border-radius: 12px; border: 1px solid #e2e8f0; background: #f8fafc; transition: all 0.3s ease;" class="card-hover">
            <h3 style="margin-bottom: 15px; font-size: 1.3rem; color: #2b6cb0;">👥 Patient Records</h3>
            <p style="margin-bottom: 20px; font-size: 0.9rem; color: #718096;">Manage incoming patient registrations and history.</p>
            <a href="patient/view_patient.php" class="btn btn-sm">Manage Patients</a>
        </div>

        <div style="padding: 30px; border-radius: 12px; border: 1px solid #e2e8f0; background: #f8fafc; transition: all 0.3s ease;" class="card-hover">
            <h3 style="margin-bottom: 15px; font-size: 1.3rem; color: #2b6cb0;">📋 Diagnostic Tests</h3>
            <p style="margin-bottom: 20px; font-size: 0.9rem; color: #718096;">Configure available lab tests and pricing schedules.</p>
            <a href="test/view_test.php" class="btn btn-sm">Manage Tests</a>
        </div>

        <div style="padding: 30px; border-radius: 12px; border: 1px solid #e2e8f0; background: #f8fafc; transition: all 0.3s ease;" class="card-hover">
            <h3 style="margin-bottom: 15px; font-size: 1.3rem; color: #2b6cb0;">🧪 Sample Collection</h3>
            <p style="margin-bottom: 20px; font-size: 0.9rem; color: #718096;">Track physical specimens and test assignments.</p>
            <a href="sample/view_sample.php" class="btn btn-sm">Manage Samples</a>
        </div>

        <div style="padding: 30px; border-radius: 12px; border: 1px solid #e2e8f0; background: #f8fafc; transition: all 0.3s ease;" class="card-hover">
            <h3 style="margin-bottom: 15px; font-size: 1.3rem; color: #2b6cb0;">📄 Actionable Reports</h3>
            <p style="margin-bottom: 20px; font-size: 0.9rem; color: #718096;">Generate, view, and print finalized diagnostic reports.</p>
            <a href="report/view_report.php" class="btn btn-sm">Manage Reports</a>
        </div>

        <div style="padding: 30px; border-radius: 12px; border: 1px solid #e2e8f0; background: #f8fafc; transition: all 0.3s ease;" class="card-hover">
            <h3 style="margin-bottom: 15px; font-size: 1.3rem; color: #2b6cb0;">💳 Billing Systems</h3>
            <p style="margin-bottom: 20px; font-size: 0.9rem; color: #718096;">Manage ledgers, invoices, and collected payments.</p>
            <a href="billing/view_bill.php" class="btn btn-sm">Manage Billing</a>
        </div>

    </div>
</div>

<style>
.card-hover:hover {
    box-shadow: 0 10px 20px rgba(0,0,0,0.06);
    transform: translateY(-5px);
    border-color: #3182ce;
}
</style>

<?php require_once 'includes/footer.php'; ?>