<?php
include_once 'Attendance.php';
$attendance = new Attendance();

if (isset($_GET['id'])) {
    $attendance_id = $_GET['id'];
    $attendance_data = $attendance->getAllAttendance();
    $attendance_entry = null;

    // Find the attendance data to edit
    foreach ($attendance_data as $data) {
        if ($data['id'] == $attendance_id) {
            $attendance_entry = $data;
            break;
        }
    }

    if ($attendance_entry && isset($_POST['update_attendance'])) {
        $attendance->updateAttendance($attendance_entry['id'], $_POST['status']);
        header("Location: index.php");
    }
}
?>

<form method="POST">
    <h3>Edit Attendance</h3>
    <input type="text" name="status" value="<?php echo $attendance_entry['status']; ?>" required>
    <button type="submit" name="update_attendance">Update Attendance</button>
</form>
