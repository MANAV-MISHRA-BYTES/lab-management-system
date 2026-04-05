<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: ../login.php"); exit(); }
require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $result_text = $_POST['result'];
    $status = $_POST['status'];
    $report_date = $_POST['report_date'];
    $sample_id = $_POST['sample_id'];

    $stmt = $conn->prepare("INSERT INTO report (result, status, report_date, sample_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $result_text, $status, $report_date, $sample_id);
    $stmt->execute();
    header("Location: view_report.php");
    exit();
}

$samples = $conn->query("SELECT sample.*, test.test_name FROM sample LEFT JOIN test ON sample.test_id = test.test_id");
require_once '../includes/header.php';
?>

<div class="glass-container">
    <div class="header-actions">
        <h2>Generate Analytical Report</h2>
        <a href="view_report.php" class="btn btn-sm" style="background: #718096;">&larr; Back to Diagnostics Log</a>
    </div>

    <form method="POST">
        <div class="form-group">
            <label>Scan Subject Vial (Sample ID)</label>
            <select name="sample_id" required>
                <option value="">-- Match Collected Sample to Report --</option>
                <?php while ($row = $samples->fetch_assoc()): ?>
                    <option value="<?php echo $row['sample_id']; ?>">SMP-<?php echo str_pad($row['sample_id'], 6, "0", STR_PAD_LEFT); ?> [ <?php echo htmlspecialchars($row['test_name']); ?> - <?php echo htmlspecialchars($row['sample_type']); ?> ]</option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Quantitative/Qualitative Findings</label>
            <textarea name="result" rows="4" placeholder="e.g., Hemoglobin 14.5 g/dL (Normal Range), Total Leukocyte Count 8000 cells/cumm." required style="width: 100%; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; font-family: inherit; font-size: 1rem; resize: vertical;"></textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Technical Status</label>
                <select name="status" required>
                    <option value="Finalized & Validated">Finalized & Validated</option>
                    <option value="Pending Re-run">Pending Re-run</option>
                    <option value="Inconclusive">Inconclusive</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Date of Final Verification</label>
                <input type="date" name="report_date" required>
            </div>
        </div>

        <div style="text-align: right; margin-top: 30px;">
            <button type="submit" class="btn">Commit Authorized Report</button>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>