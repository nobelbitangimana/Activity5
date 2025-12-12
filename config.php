<?php
$servername = "localhost";       // school server host
$username = "YOUR_USERNAME";     // school server DB username
$password = "YOUR_PASSWORD";     // school server DB password
$dbname = "YOUR_DB_NAME";        // school server DB name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>






<!--git init          
git add .
git commit -m "
git branch -M main
git remote add origin https://github.com/nobelbitangimana/attendance.git
git push -u origin main-->