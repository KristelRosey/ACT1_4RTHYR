<?php
include_once 'Student.php';
include_once 'Attendance.php';

$student = new Student();
$attendance = new Attendance();

if (isset($_POST['create_student'])) {
$student->createStudent($_POST['name'], $_POST['email']);
}

if (isset($_POST['create_attendance'])) {
$attendance->createAttendance($_POST['student_id'], $_POST['status']);
}


if (isset($_GET['delete_student'])) {
$student->deleteStudent($_GET['delete_student']);
}


if (isset($_GET['delete_attendance'])) {
$attendance->deleteAttendance($_GET['delete_attendance']);
}


if (isset($_POST['update_student'])) {
$student->updateStudent($_POST['student_id'], $_POST['name'], $_POST['email']);
}


if (isset($_POST['update_attendance'])) {
$attendance->updateAttendance($_POST['attendance_id'], $_POST['status']);
}


$search = isset($_GET['search']) ? $_GET['search'] : '';


$students = $student->getAllStudents();
$filteredStudents = array_filter($students, function($student_data) use ($search) {
return strpos(strtolower($student_data['name']), strtolower($search)) !== false ||
strpos(strtolower($student_data['email']), strtolower($search)) !== false;
});


$attendanceRecords = $attendance->getAllAttendance();
$filteredAttendance = array_filter($attendanceRecords, function($attendance_data) use ($search) {
return strpos(strtolower($attendance_data['status']), strtolower($search)) !== false;
});

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CRUD Operations</title>
<link rel="stylesheet" href="style.css">
<script>
function liveSearch() {
var input = document.getElementById("searchInput").value;
window.location.href = "?search=" + input;
}
</script>
</head>
<body>


<div id="students">
<h2>Student CRUD Operations</h2>


<form method="POST">
<h3>Create Student</h3>
<input type="text" name="name" placeholder="Name" required>
<input type="email" name="email" placeholder="Email" required>
<button type="submit" name="create_student">Create Student</button>
</form>

<h3>Student List</h3>
<table>
<thead>
<tr>
<th>Student ID</th>
<th>Name</th>
<th>Email</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php foreach ($students as $student_data): ?>
<tr>
<td><?php echo $student_data['id']; ?></td>
<td><?php echo $student_data['name']; ?></td>
<td><?php echo $student_data['email']; ?></td>
<td>
<a href="edit_student.php?id=<?php echo $student_data['id']; ?>">Edit</a> |
<a href="?delete_student=<?php echo $student_data['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<div id="attendance">
<h2>Attendance CRUD Operations</h2>


<form method="POST">
<h3>Create Attendance</h3>
<input type="number" name="student_id" placeholder="Student ID" required>
<input type="text" name="status" placeholder="Status (Present/Absent)" required>
<button type="submit" name="create_attendance">Create Attendance</button>
</form>


<h3>Attendance Records</h3>
<table>
<thead>
<tr>
<th>Attendance ID</th>
<th>Student ID</th>
<th>Status</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php foreach ($attendanceRecords as $attendance_data): ?>
<tr>
<td><?php echo $attendance_data['id']; ?></td>
<td><?php echo $attendance_data['student_id']; ?></td>
<td><?php echo $attendance_data['status']; ?></td>
<td>
<a href="edit_attendance.php?id=<?php echo $attendance_data['id']; ?>">Edit</a> |
<a href="?delete_attendance=<?php echo $attendance_data['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</body>
</html>