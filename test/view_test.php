<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: ../login.php"); exit(); }
require '../config/db.php';

$result = $conn->query("SELECT * FROM test ORDER BY test_id DESC");
require_once '../includes/header.php';
?>
<div class="glass-container">
    <?php if(isset($_GET['msg'])): ?>
        <?php 
            $msgType = ($_GET['msg'] == 'deleted') ? 'alert-error' : 'alert-success'; 
            $msgText = '';
            if ($_GET['msg'] == 'added') $msgText = 'Diagnostic test added to catalog!';
            if ($_GET['msg'] == 'updated') $msgText = 'Test details updated successfully!';
            if ($_GET['msg'] == 'deleted') $msgText = 'Test removed completely.';
        ?>
        <?php if($msgText): ?>
            <div class="alert <?php echo $msgType; ?>" style="margin-bottom: 20px;">
                <?php echo $msgText; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="header-actions">
        <h2 style="margin: 0; text-align: left;">Diagnostic Catalog</h2>
        <a href="add_test.php" class="btn btn-sm">+ Define New Standard Test</a>
    </div>

    <div style="overflow-x: auto;">
        <table>
            <tr>
                <th>Test Register Code</th>
                <th>Test Nomenclature</th>
                <th>Discipline</th>
                <th>Prescribed Rate (INR)</th>
                <th>Action</th>
            </tr>
            <?php if($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td style="font-weight: 600;">TST-<?php echo str_pad($row['test_id'], 4, "0", STR_PAD_LEFT); ?></td>
                    <td><?php echo htmlspecialchars($row['test_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['test_type']); ?></td>
                    <td>₹ <?php echo number_format($row['test_price'], 2); ?></td>
                    <td>
                        <a href="edit_test.php?id=<?php echo $row['test_id']; ?>" class="btn btn-sm" style="background: #ecc94b; color: #744210;">Edit</a>
                        <a href="delete_test.php?id=<?php echo $row['test_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('WARNING: Are you sure you want to delete this test?');">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" style="text-align: center; color: #a0aec0; padding: 30px;">There are no tests registered in the database schema yet.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>