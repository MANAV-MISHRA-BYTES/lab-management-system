<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: ../login.php"); exit(); }
require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sample_type = $_POST['sample_type'];
    $collection_date = $_POST['collection_date'];
    $test_id = $_POST['test_id'];

    $stmt = $conn->prepare("INSERT INTO sample (sample_type, collection_date, test_id) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $sample_type, $collection_date, $test_id);
    $stmt->execute();
    header("Location: view_sample.php");
    exit();
}
$tests = $conn->query("SELECT * FROM test");
require_once '../includes/header.php';
?>

<div class="glass-container">
    <div class="header-actions">
        <h2>Record Specimen Sample</h2>
        <a href="view_sample.php" class="btn btn-sm" style="background: #718096;">&larr; Back to Samples Vault</a>
    </div>

    <form method="POST">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Nature of Biological Sample</label>
                <select name="sample_type" required>
                    <option value="">-- Specify Type --</option>
                    <option value="Blood Serum">Blood Serum</option>
                    <option value="Urine">Urine</option>
                    <option value="Saliva/Swab">Saliva/Swab</option>
                    <option value="Tissue Biopsy">Tissue Biopsy</option>
                    <option value="Other Fluid">Other Fluid</option>
                </select>
            </div>
            <div class="form-group">
                <label>Extraction / Collection Date</label>
                <input type="date" name="collection_date" required>
            </div>
        </div>
        
        <div class="form-group">
            <label>Correlating Diagnostic Test Requirement</label>
            <select name="test_id" required>
                <option value="">-- Bind Required Test to this Sample --</option>
                <?php while ($row = $tests->fetch_assoc()): ?>
                    <option value="<?php echo $row['test_id']; ?>"><?php echo htmlspecialchars($row['test_name']); ?> (Ref: TST-<?php echo str_pad($row['test_id'], 4, "0", STR_PAD_LEFT); ?>)</option>
                <?php endwhile; ?>
            </select>
        </div>

        <div style="text-align: right; margin-top: 30px;">
            <button type="submit" class="btn">Log Specimen Entry</button>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>