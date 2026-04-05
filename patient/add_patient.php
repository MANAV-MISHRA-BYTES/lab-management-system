<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: ../login.php"); exit(); }
require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];

    $stmt = $conn->prepare("INSERT INTO patient (name, gender, age, contact, address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiss", $name, $gender, $age, $contact, $address);
    $stmt->execute();
    header("Location: view_patient.php?msg=added");
    exit();
}

require_once '../includes/header.php';
?>

<div class="glass-container">
    <div class="header-actions">
        <h2>Add New Patient Info</h2>
        <a href="view_patient.php" class="btn btn-sm" style="background: #718096;">&larr; Back to Patient List</a>
    </div>

    <form method="POST">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="John Doe" required>
            </div>
            <div class="form-group">
                <label>Gender</label>
                <select name="gender" required>
                    <option value="">-- Select Gender --</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Age (Years)</label>
                <input type="number" name="age" placeholder="35" required>
            </div>
            <div class="form-group">
                <label>Contact Number</label>
                <input type="text" name="contact" placeholder="+91-XXXX-XXXXXX" required>
            </div>
        </div>

        <div class="form-group">
            <label>Residential Address</label>
            <input type="text" name="address" placeholder="123 Example St, Noida, UP" required>
        </div>

        <div style="text-align: right; margin-top: 30px;">
            <button type="submit" class="btn">Register Patient</button>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>