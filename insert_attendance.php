<?php
include 'db_connect.php';

$full_name = $_POST['full_name'];
$session_date = $_POST['session_date'];
$status = $_POST['status'];
$session_type = $_POST['session_type'];
$comment = $_POST['comment'];

$sql = "INSERT INTO students (full_name, session_date, status, session_type, comment)
        VALUES ('$full_name', '$session_date', '$status', '$session_type', '$comment')";

if (mysqli_query($conn, $sql)) {
    echo "Attendance saved successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
