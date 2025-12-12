<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Student Dashboard</title>
  <style>
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
    th { background-color: #f4f4f4; }
  </style>
</head>
<body>
  <h2>Attendance Dashboard</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Student Name</th>
      <th>Date</th>
      <th>Status</th>
      <th>Session Type</th>
      <th>Comments</th>
    </tr>

    <?php
    $result = mysqli_query($conn, "SELECT * FROM students ORDER BY session_date DESC");
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['full_name']}</td>
                <td>{$row['session_date']}</td>
                <td>{$row['status']}</td>
                <td>{$row['session_type']}</td>
                <td>{$row['comment']}</td>
              </tr>";
    }
    ?>
  </table>
</body>
</html>
