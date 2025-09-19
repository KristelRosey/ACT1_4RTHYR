<?php
include_once 'Student.php';
$student = new Student();

if (isset($_GET['id'])) {
    $student_id = $_GET['id'];
    $students = $student->getAllStudents();
    $student_data = null;

    // Find the student data to edit
    foreach ($students as $data) {
        if ($data['id'] == $student_id) {
            $student_data = $data;
            break;
        }
    }

    if ($student_data && isset($_POST['update_student'])) {
        $student->updateStudent($student_data['id'], $_POST['name'], $_POST['email']);
        header("Location: index.php");
    }
}
?>

<form method="POST">
    <h3>Edit Student</h3>
    <input type="text" name="name" value="<?php echo $student_data['name']; ?>" required>
    <input type="email" name="email" value="<?php echo $student_data['email']; ?>" required>
    <button type="submit" name="update_student">Update Student</button>
</form>
