<?php
session_start();
include "php/db.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: index.html");
    exit;
}

$id = $_SESSION['student_id'];

$sql = "SELECT * FROM students WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="glass">
    <h2>Student Information</h2>

    <p><strong>Student ID:</strong> <?= htmlspecialchars($student['student_id']) ?></p>
    <p><strong>Name:</strong>
        <?= htmlspecialchars($student['lname']) ?>,
        <?= htmlspecialchars($student['fname']) ?>
        <?= htmlspecialchars($student['midname']) ?>
    </p>
    <p><strong>Course:</strong> <?= htmlspecialchars($student['course']) ?></p>
    <p><strong>Year & Section:</strong> <?= htmlspecialchars($student['year_section']) ?></p>
    <p><strong>School Year:</strong> <?= htmlspecialchars($student['school_year']) ?></p>
    <p><strong>Date Enrolled:</strong> <?= htmlspecialchars($student['date_enrolled']) ?></p>

    <form action="php/logout.php" method="POST" style="margin-top:20px;">
        <button type="submit">Log Out</button>
    </form>
</div>

</body>
</html>
