<?php
include "db.php";

$student_id = $_POST['student_id'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql = "INSERT INTO students
(student_id, password, fname, lname, midname, course, year_section, school_year, date_enrolled)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, CURDATE())";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "ssssssss",
    $student_id,
    $password,
    $_POST['fname'],
    $_POST['lname'],
    $_POST['midname'],
    $_POST['course'],
    $_POST['year_section'],
    $_POST['school_year']
);

echo $stmt->execute() ? "success" : "Student ID already exists";
