<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Dashboard - Attendance Management System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <h1>Attendance Management System</h1>
    <p>Student Dashboard</p>
  </header>

  <div class="container">
    <h2>Attendance History</h2>
    <table>
      <thead>
        <tr>
          <th>Date</th>
          <th>Session Type</th>
          <th>Status</th>
          <th>Comments</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Oct 1, 2025</td>
          <td><span class="tag lecture">Lecture</span></td>
          <td class="status-present">Present</td>
          <td>Introduction to Attendance System</td>
        </tr>
        <tr>
          <td>Oct 3, 2025</td>
          <td><span class="tag lab">Lab</span></td>
          <td class="status-present">Present</td>
          <td>Bring lab coats and laptops</td>
        </tr>
        <tr>
          <td>Oct 8, 2025</td>
          <td><span class="tag lecture">Lecture</span></td>
          <td class="status-absent">Absent</td>
          <td>-</td>
        </tr>
        <tr>
          <td>Oct 10, 2025</td>
          <td><span class="tag lab">Lab</span></td>
          <td class="status-present">Present</td>
          <td>Data entry practical</td>
        </tr>
        <tr>
          <td>Oct 15, 2025</td>
          <td><span class="tag lecture">Lecture</span></td>
          <td class="status-present">Present</td>
          <td>Guest lecture by faculty intern</td>
        </tr>
      </tbody>
    </table>

    <div class="faculty-note">
      <strong>Faculty Note:</strong>  
      Next week’s lab will involve group activities. Please bring your ID cards and lab coats.
    </div>

    <div class="report-form">
      <h2>Report Attendance Issue</h2>
      <p>If you think there’s an error in your attendance record, fill out this form.</p>
      <form id="issueForm">
        <label for="sessionDate">Session Date</label>
        <input type="date" id="sessionDate" required>

        <label for="issueDetails">Describe the issue</label>
        <textarea id="issueDetails" rows="4" required placeholder="Describe the attendance issue..."></textarea>

        <button type="submit">Submit Report</button>
      </form>
    </div>
  </div>

  <footer>
    &copy; 2025 Attendance Management System | Ashesi University
  </footer>

  <script>
    const form = document.getElementById('issueForm');
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      const date = document.getElementById('sessionDate').value;
      const details = document.getElementById('issueDetails').value;
      alert(`Attendance issue submitted for ${date}:\n\n${details}\n\nYour report has been sent to the registrar.`);
      form.reset();
    });
  </script>
</body>
</html>
