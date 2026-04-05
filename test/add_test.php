<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: ../login.php"); exit(); }
require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $test_name = $_POST['test_name'];
    $test_type = $_POST['test_type'];
    $test_price = $_POST['test_price'];

    $stmt = $conn->prepare("INSERT INTO test (test_name, test_type, test_price) VALUES (?, ?, ?)");
    $stmt->bind_param("ssd", $test_name, $test_type, $test_price);
    $stmt->execute();
    header("Location: view_test.php?msg=added");
    exit();
}
require_once '../includes/header.php';
?>
<div class="glass-container">
    <div class="header-actions">
        <h2>Register Laboratory Test</h2>
        <a href="view_test.php" class="btn btn-sm" style="background: #718096;">&larr; Back to Catalog</a>
    </div>

    <form method="POST">
        <div class="form-group">
            <label>Nomenclature of Test</label>
            <input type="text" name="test_name" placeholder="E.g. Complete Blood Count (CBC)" required>
        </div>
        <div class="form-group">
            <label>Categorical Type</label>
            <select name="test_type" required>
                <option value="">-- Specify Medical Displine --</option>
                <option value="Hematology">Hematology</option>
                <option value="Biochemistry">Biochemistry</option>
                <option value="Microbiology">Microbiology</option>
                <option value="Pathology">Pathology</option>
                <option value="Immunology">Immunology</option>
            </select>
        </div>
        <div class="form-group">
            <label>Billed Amount (INR ₹)</label>
            <input type="number" step="0.01" name="test_price" placeholder="450.00" required>
        </div>
        <div style="text-align: right; margin-top: 30px;">
            <button type="submit" class="btn">Add Test to Catalog</button>
        </div>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>