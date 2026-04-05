<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: ../login.php"); exit(); }
require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $bill_date = $_POST['bill_date'];
    $amount = $_POST['amount'];
    $payment_status = $_POST['payment_status'];
    $patient_id = $_POST['patient_id'];

    $stmt = $conn->prepare("INSERT INTO billing (bill_date, amount, payment_status, patient_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdsi", $bill_date, $amount, $payment_status, $patient_id);
    $stmt->execute();
    header("Location: view_bill.php");
    exit();
}
$patients = $conn->query("SELECT * FROM patient");
require_once '../includes/header.php';
?>

<div class="glass-container">
    <div class="header-actions">
        <h2>Generate Analytical Invoice</h2>
        <a href="view_bill.php" class="btn btn-sm" style="background: #718096;">&larr; Back to Financial Ledger</a>
    </div>

    <form method="POST">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Select Billed Party (Patient)</label>
                <select name="patient_id" required>
                    <option value="">-- Associate with Registered Patient --</option>
                    <?php while ($row = $patients->fetch_assoc()): ?>
                        <option value="<?php echo $row['patient_id']; ?>"><?php echo htmlspecialchars($row['name']); ?> [PTS-<?php echo str_pad($row['patient_id'], 4, "0", STR_PAD_LEFT); ?>]</option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Date of Transaction</label>
                <input type="date" name="bill_date" required>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Calculated Total Sum (INR)</label>
                <input type="number" step="0.01" name="amount" placeholder="2500.00" required>
            </div>
            <div class="form-group">
                <label>Clearance Standing</label>
                <select name="payment_status" required>
                    <option value="Paid in Full">Paid in Full</option>
                    <option value="Pending Authorization">Pending Authorization</option>
                    <option value="Overdue">Overdue</option>
                    <option value="Voided">Voided</option>
                </select>
            </div>
        </div>

        <div style="text-align: right; margin-top: 30px;">
            <button type="submit" class="btn" style="background: linear-gradient(135deg, #38a169 0%, #2f855a 100%);">Finalize Financial Invoice</button>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>