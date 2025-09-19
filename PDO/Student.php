<?php
include_once 'Database.php';

class Student extends Database {
    private $table = "students";

    // Create Student
    public function createStudent($name, $email) {
        $query = "INSERT INTO " . $this->table . " (name, email) VALUES (?, ?)";
        return $this->create($query, [$name, $email]);
    }

    // Get all Students
    public function getAllStudents() {
        $query = "SELECT * FROM " . $this->table;
        return $this->read($query);
    }

    // Update Student
    public function updateStudent($student_id, $name, $email) {
        $query = "UPDATE " . $this->table . " SET name = ?, email = ? WHERE id = ?";
        return $this->update($query, [$name, $email, $student_id]);
    }

    // Delete Student
    public function deleteStudent($student_id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        return $this->delete($query, [$student_id]);
    }
}
?>
