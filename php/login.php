<?php
session_start();
include "db.php";

$student_id = $_POST['student_id'];
$password   = $_POST['password'];

$sql = "SELECT * FROM students WHERE student_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    if (password_verify($password, $row['password'])) {
        $_SESSION['student_id'] = $row['id'];
        header("Location: ../dashboard.php");
        exit;
    }
}

// Login failed → return to login page with error flag
header("Location: ../index.php?error=1");
exit;
