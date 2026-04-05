<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: ../login.php"); exit(); }
require '../config/db.php';

$query = "SELECT billing.*, patient.name AS patient_name FROM billing LEFT JOIN patient ON billing.patient_id = patient.patient_id ORDER BY bill_id DESC";
$result = $conn->query($query);
require_once '../includes/header.php';
?>

<div class="glass-container">
    <div class="header-actions">
        <h2 style="margin: 0; text-align: left;">Clinical Ledger Book</h2>
        <a href="add_bill.php" class="btn btn-sm">+ Insert Financial Record</a>
    </div>

    <div style="overflow-x: auto;">
        <table>
            <tr>
                <th>Invoice Key</th>
                <th>Party Debited</th>
                <th>Transaction Processed</th>
                <th>Financial Extent</th>
                <th>Clearance</th>
            </tr>
            <?php if($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td style="font-weight: 600; color: #4a5568;">INV-<?php echo str_pad($row['bill_id'], 7, "0", STR_PAD_LEFT); ?></td>
                    <td><?php echo htmlspecialchars($row['patient_name'] ? $row['patient_name'] : 'Deleted Account'); ?></td>
                    <td><?php echo htmlspecialchars($row['bill_date']); ?></td>
                    <td style="font-family: monospace; font-size: 1.1em;">₹ <?php echo number_format($row['amount'], 2); ?></td>
                    <td>
                        <?php if($row['payment_status'] == 'Paid in Full'): ?>
                            <span style="background: #e6ffed; padding: 4px 8px; border-radius: 4px; border: 1px solid #7ce38b; color: #166534; font-size: 0.8em; font-weight: 600;">Paid</span>
                        <?php elseif($row['payment_status'] == 'Pending Authorization'): ?>
                            <span style="background: #fdf6e3; padding: 4px 8px; border-radius: 4px; border: 1px solid #ecc94b; color: #975a16; font-size: 0.8em; font-weight: 600;">Pending</span>
                        <?php else: ?>
                            <span style="background: #fff5f5; padding: 4px 8px; border-radius: 4px; border: 1px solid #fc8181; color: #9b2c2c; font-size: 0.8em; font-weight: 600;"><?php echo htmlspecialchars($row['payment_status']); ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: #a0aec0; padding: 30px;">There are currently no invoices logged in the ledger.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>