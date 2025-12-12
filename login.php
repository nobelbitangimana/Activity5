<?php
session_start();
include 'config.php';

$username = $_POST['username'];
$password = $_POST['password'];
$userType = $_POST['userType'];

// sanitize
$username = mysqli_real_escape_string($conn, $username);
$password = mysqli_real_escape_string($conn, $password);
$userType = mysqli_real_escape_string($conn, $userType);

// check login
$sql = "SELECT * FROM users WHERE username='$username' AND password='$password' AND user_type='$userType'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  $_SESSION['username'] = $row['username'];
  $_SESSION['user_type'] = $row['user_type'];

  // redirect based on user type
  if ($userType == 'student') {
    header("Location: dashboard.php");
  } elseif ($userType == 'lecturer') {
    header("Location: lecturer_dashboard.php");
  } else {
    header("Location: intern_dashboard.php");
  }
  exit();
} else {
  echo "<script>alert('Invalid login credentials. Please try again.'); window.location.href='login.html';</script>";
}
?>
