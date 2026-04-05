<?php
$conn = mysqli_connect("localhost", "root", "", "lab_management");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>