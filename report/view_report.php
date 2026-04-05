<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: ../login.php"); exit(); }
require '../config/db.php';

$query = "SELECT report.*, sample.sample_type, test.test_name FROM report 
          LEFT JOIN sample ON report.sample_id = sample.sample_id 
          LEFT JOIN test ON sample.test_id = test.test_id 
          ORDER BY report_id DESC";
$result = $conn->query($query);
require_once '../includes/header.php';
?>

<div class="glass-container">
    <div class="header-actions">
        <h2 style="margin: 0; text-align: left;">Diagnostics Information System (DIS)</h2>
        <a href="add_report.php" class="btn btn-sm">+ Authorize Pathologist Report</a>
    </div>

    <div style="overflow-x: auto;">
        <table>
            <tr>
                <th>Dossier Num</th>
                <th>Extracted From</th>
                <th>Diagnostic Path</th>
                <th>Clinical Extract (Result)</th>
                <th>Integrity</th>
                <th>Published</th>
                <th>Action</th>
            </tr>
            <?php if($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td style="font-weight: 600; color: #38a169;">REP-<?php echo str_pad($row['report_id'], 5, "0", STR_PAD_LEFT); ?></td>
                    <td><?php echo htmlspecialchars($row['sample_type'] ? $row['sample_type'] : 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($row['test_name'] ? $row['test_name'] : 'Orphan Sample Data'); ?></td>
                    <td style="font-size: 0.9em; max-width: 250px; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;" title="<?php echo htmlspecialchars($row['result']); ?>">
                        <?php echo htmlspecialchars($row['result']); ?>
                    </td>
                    <td>
                        <?php if($row['status'] == 'Finalized & Validated'): ?>
                            <span style="color: green; font-weight: bold;">✔ Valid</span>
                        <?php else: ?>
                            <span style="color: #e53e3e; font-weight: bold;">⚠ <?php echo htmlspecialchars($row['status']); ?></span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['report_date']); ?></td>
                    <td>
                        <a href="print_report.php?id=<?php echo $row['report_id']; ?>" target="_blank" class="btn btn-sm" style="background-color: #3182ce; padding: 4px 10px; font-size: 0.8em; text-decoration: none;">📄 Print/PDF</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: #a0aec0; padding: 30px;">Zero diagnostic dossiers have been fully compiled here.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>