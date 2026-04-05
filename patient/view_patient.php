<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: ../login.php"); exit(); }
require '../config/db.php';

$result = $conn->query("SELECT * FROM patient ORDER BY patient_id DESC");

require_once '../includes/header.php';
?>

<div class="glass-container">
    <?php if(isset($_GET['msg'])): ?>
        <?php 
            $msgType = ($_GET['msg'] == 'deleted') ? 'alert-error' : 'alert-success'; 
            $msgText = '';
            if ($_GET['msg'] == 'added') $msgText = 'Patient registered successfully!';
            if ($_GET['msg'] == 'updated') $msgText = 'Patient details updated successfully!';
            if ($_GET['msg'] == 'deleted') $msgText = 'Patient record removed completely.';
        ?>
        <?php if($msgText): ?>
            <div class="alert <?php echo $msgType; ?>" style="margin-bottom: 20px;">
                <?php echo $msgText; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="header-actions">
        <h2 style="margin: 0; text-align: left;">Patient Directory</h2>
        <a href="add_patient.php" class="btn btn-sm">+ Track New Patient</a>
    </div>

    <div style="overflow-x: auto;">
        <table>
            <tr>
                <th>System ID</th>
                <th>Full Name</th>
                <th>Gen</th>
                <th>Age</th>
                <th>Contact</th>
                <th>Address</th>
                <th>Management</th>
            </tr>
            <?php if($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td style="font-weight: 600;">PTS-<?php echo str_pad($row['patient_id'], 4, "0", STR_PAD_LEFT); ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['gender']); ?></td>
                    <td><?php echo htmlspecialchars($row['age']); ?></td>
                    <td><?php echo htmlspecialchars($row['contact']); ?></td>
                    <td><?php echo htmlspecialchars($row['address']); ?></td>
                    <td>
                        <a href="edit_patient.php?id=<?php echo $row['patient_id']; ?>" class="btn btn-sm" style="background: #ecc94b; color: #744210; margin-right: 5px;">Edit</a>
                        <a href="delete_patient.php?id=<?php echo $row['patient_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('WARNING: Are you sure you wish to completely remove this patient from the permanent record?');">Remove</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: #a0aec0; padding: 30px;">No patient records found in the database.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>