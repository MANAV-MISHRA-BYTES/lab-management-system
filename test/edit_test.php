<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: ../login.php"); exit(); }
require '../config/db.php';

if (!isset($_GET['id'])) {
    header("Location: view_test.php");
    exit();
}
$test_id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM test WHERE test_id = ?");
$stmt->bind_param("i", $test_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Test not found!";
    exit();
}
$test = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $test_name = $_POST['test_name'];
    $test_type = $_POST['test_type'];
    $test_price = $_POST['test_price'];

    $update_stmt = $conn->prepare("UPDATE test SET test_name=?, test_type=?, test_price=? WHERE test_id=?");
    $update_stmt->bind_param("ssdi", $test_name, $test_type, $test_price, $test_id);
    $update_stmt->execute();
    
    header("Location: view_test.php?msg=updated");
    exit();
}

require_once '../includes/header.php';
?>
<div class="glass-container">
    <div class="header-actions">
        <h2>Modify Diagnostic Test</h2>
        <a href="view_test.php" class="btn btn-sm" style="background: #718096;">&larr; Cancel Edit</a>
    </div>

    <form method="POST">
        <div class="form-group">
            <label>Nomenclature of Test</label>
            <input type="text" name="test_name" value="<?php echo htmlspecialchars($test['test_name']); ?>" required>
        </div>
        <div class="form-group">
            <label>Categorical Type</label>
            <select name="test_type" required>
                <option value="Hematology" <?php if($test['test_type'] == 'Hematology') echo 'selected'; ?>>Hematology</option>
                <option value="Biochemistry" <?php if($test['test_type'] == 'Biochemistry') echo 'selected'; ?>>Biochemistry</option>
                <option value="Microbiology" <?php if($test['test_type'] == 'Microbiology') echo 'selected'; ?>>Microbiology</option>
                <option value="Pathology" <?php if($test['test_type'] == 'Pathology') echo 'selected'; ?>>Pathology</option>
                <option value="Immunology" <?php if($test['test_type'] == 'Immunology') echo 'selected'; ?>>Immunology</option>
            </select>
        </div>
        <div class="form-group">
            <label>Billed Amount (INR ₹)</label>
            <input type="number" step="0.01" name="test_price" value="<?php echo htmlspecialchars($test['test_price']); ?>" required>
        </div>
        <div style="text-align: right; margin-top: 30px;">
            <button type="submit" class="btn">Update Test Parameters</button>
        </div>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>
