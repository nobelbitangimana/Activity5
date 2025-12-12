<!DOCTYPE html>
<html>
<head>
  <title>Add Attendance</title>
</head>
<body>
  <h2>Record Attendance</h2>
  <form action="insert_attendance.php" method="POST">
    <label>Student Name:</label>
    <input type="varchar(100)" name="full_name" required><br><br>

    <label>Date:</label>
    <input type="date" name="session_date" required><br><br>

    <label>Status:</label>
    <select name="status" required>
      <option value="Present">Present</option>
      <option value="Absent">Absent</option>
    </select><br><br>

    <label>Session Type:</label>
    <select name="session_type" required>
      <option value="Lecture">Lecture</option>
      <option value="Lab">Lab</option>
    </select><br><br>

    <label>Comments:</label><br>
    <textarea name="comment"></textarea><br><br>

    <button type="submit">Save Attendance</button>
  </form>
</body>
</html>
