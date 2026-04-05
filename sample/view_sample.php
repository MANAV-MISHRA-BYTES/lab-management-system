<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: ../login.php"); exit(); }
require '../config/db.php';

$query = "SELECT sample.*, test.test_name FROM sample LEFT JOIN test ON sample.test_id = test.test_id ORDER BY sample_id DESC";
$result = $conn->query($query);
require_once '../includes/header.php';
?>

<div class="glass-container">
    <div class="header-actions">
        <h2 style="margin: 0; text-align: left;">Specimen Vault System</h2>
        <a href="add_sample.php" class="btn btn-sm">+ Log New Specimen Inventory</a>
    </div>

    <div style="overflow-x: auto;">
        <table>
            <tr>
                <th>Vial Barcode ID</th>
                <th>Biological Nature</th>
                <th>Harvested On</th>
                <th>Bound Diagnostic Standard</th>
            </tr>
            <?php if($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td style="font-weight: 600; color: #d69e2e;">SMP-<?php echo str_pad($row['sample_id'], 6, "0", STR_PAD_LEFT); ?></td>
                    <td><?php echo htmlspecialchars($row['sample_type']); ?></td>
                    <td><?php echo htmlspecialchars($row['collection_date']); ?></td>
                    <td><?php echo htmlspecialchars($row['test_name'] ? $row['test_name'] : 'Unknown'); ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center; color: #a0aec0; padding: 30px;">The specimen tracking vault is entirely empty right now.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>