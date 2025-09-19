<?php
include_once 'Database.php';

class Attendance extends Database {
    private $table = "attendance";


    public function createAttendance($student_id, $status) {
        $query = "INSERT INTO " . $this->table . " (student_id, status) VALUES (?, ?)";
        return $this->create($query, [$student_id, $status]);
    }

   
    public function getAttendance($student_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE student_id = ?";
        return $this->read($query, [$student_id]);
    }

 
    public function getAllAttendance() {
        $query = "SELECT * FROM " . $this->table;
        return $this->read($query);
    }

 
    public function updateAttendance($attendance_id, $status) {
        $query = "UPDATE " . $this->table . " SET status = ? WHERE id = ?";
        return $this->update($query, [$status, $attendance_id]);
    }

   
    public function deleteAttendance($attendance_id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        return $this->delete($query, [$attendance_id]);
    }
}
?>
