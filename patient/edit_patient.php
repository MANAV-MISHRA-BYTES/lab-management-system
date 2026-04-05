<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: ../login.php"); exit(); }
require '../config/db.php';

if (!isset($_GET['id'])) {
    header("Location: view_patient.php");
    exit();
}
$patient_id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM patient WHERE patient_id = ?");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Patient not found!";
    exit();
}
$patient = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];

    $update_stmt = $conn->prepare("UPDATE patient SET name=?, gender=?, age=?, contact=?, address=? WHERE patient_id=?");
    $update_stmt->bind_param("ssissi", $name, $gender, $age, $contact, $address, $patient_id);
    $update_stmt->execute();
    
    header("Location: view_patient.php?msg=updated");
    exit();
}

require_once '../includes/header.php';
?>

<div class="glass-container">
    <div class="header-actions">
        <h2>Edit Patient Profile</h2>
        <a href="view_patient.php" class="btn btn-sm" style="background: #718096;">&larr; Cancel Edit</a>
    </div>

    <form method="POST">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($patient['name']); ?>" required>
            </div>
            <div class="form-group">
                <label>Gender</label>
                <select name="gender" required>
                    <option value="Male" <?php if($patient['gender'] == 'Male') echo 'selected'; ?>>Male</option>
                    <option value="Female" <?php if($patient['gender'] == 'Female') echo 'selected'; ?>>Female</option>
                    <option value="Other" <?php if($patient['gender'] == 'Other') echo 'selected'; ?>>Other</option>
                </select>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Age (Years)</label>
                <input type="number" name="age" value="<?php echo htmlspecialchars($patient['age']); ?>" required>
            </div>
            <div class="form-group">
                <label>Contact Number</label>
                <input type="text" name="contact" value="<?php echo htmlspecialchars($patient['contact']); ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label>Residential Address</label>
            <input type="text" name="address" value="<?php echo htmlspecialchars($patient['address']); ?>" required>
        </div>

        <div style="text-align: right; margin-top: 30px;">
            <button type="submit" class="btn">Update Information</button>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
