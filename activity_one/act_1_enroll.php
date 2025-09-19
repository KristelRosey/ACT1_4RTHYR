<?php

class Course {
    private $courseCode;
    private $courseName;
    private $cost;
    
    public function __construct($courseCode, $courseName, $cost = 1450) {
        $this->courseCode = $courseCode;
        $this->courseName = $courseName;
        $this->cost = $cost;
    }
    
    public function getCourseCode() {
        return $this->courseCode;
    }
    
    public function getCourseName() {
        return $this->courseName;
    }
    
    public function getCost() {
        return $this->cost;
    }
    
    public function setCost($cost) {
        $this->cost = $cost;
    }
    
    public function __toString() {
        return $this->courseCode . " - " . $this->courseName . " (₱" . number_format($this->cost, 2) . ")";
    }
}

class Student {
    private $studentId;
    private $name;
    private $courses;
    private $isEnrolled;
    
    public function __construct($studentId, $name) {
        $this->studentId = $studentId;
        $this->name = $name;
        $this->courses = array();
        $this->isEnrolled = false;
    }
    
    
    public function enroll() {
        $this->isEnrolled = true;
        echo "Student " . $this->name . " (ID: " . $this->studentId . ") has been enrolled successfully!<br><br>";
    }
    
 
    public function addCourse(Course $course) {
        if (!$this->isEnrolled) {
            echo "Error: Student must be enrolled first before adding courses!<br>";
            return false;
        }
        
     
        foreach ($this->courses as $existingCourse) {
            if ($existingCourse->getCourseCode() === $course->getCourseCode()) {
                echo "Course " . $course->getCourseCode() . " is already enrolled!<br>";
                return false;
            }
        }
        
        $this->courses[] = $course;
        echo "Course added: " . $course . "<br>";
        return true;
    }
    
 
    public function deleteCourse($courseCode) {
        if (!$this->isEnrolled) {
            echo "Error: Student is not enrolled!<br>";
            return false;
        }
        
        for ($i = 0; $i < count($this->courses); $i++) {
            if ($this->courses[$i]->getCourseCode() === $courseCode) {
                $removedCourse = $this->courses[$i];
                array_splice($this->courses, $i, 1);
                echo "Course removed: " . $removedCourse . "<br>";
                return true;
            }
        }
        
        echo "Course with code " . $courseCode . " not found!<br>";
        return false;
    }
    

    public function getTotalEnrollmentFee() {
        $total = 0;
        foreach ($this->courses as $course) {
            $total += $course->getCost();
        }
        return $total;
    }
    
    
    public function displayStudentInfo() {
        echo "<h3>Student Information</h3>";
        echo "Student ID: " . $this->studentId . "<br>";
        echo "Name: " . $this->name . "<br>";
        echo "Enrollment Status: " . ($this->isEnrolled ? "Enrolled" : "Not Enrolled") . "<br>";
        echo "Number of Courses: " . count($this->courses) . "<br><br>";
        
        if (count($this->courses) > 0) {
            echo "<h4>Enrolled Courses:</h4>";
            foreach ($this->courses as $index => $course) {
                echo ($index + 1) . ". " . $course . "<br>";
            }
            echo "<br><strong>Total Enrollment Fee: ₱" . number_format($this->getTotalEnrollmentFee(), 2) . "</strong><br><br>";
        } else {
            echo "No courses enrolled yet.<br><br>";
        }
    }
    

    public function getStudentId() {
        return $this->studentId;
    }
    
    public function getName() {
        return $this->name;
    }
    
    public function getCourses() {
        return $this->courses;
    }
    
    public function isStudentEnrolled() {
        return $this->isEnrolled;
    }
}


echo "<h2>Student Enrollment System</h2>";


$student1 = new Student("2024-001", "Juan Dela Cruz");


$course1 = new Course("CS101", "Introduction to Programming");
$student1->addCourse($course1);


$student1->enroll();


$course1 = new Course("CS101", "Introduction to Programming");
$course2 = new Course("CS102", "Data Structures and Algorithms");
$course3 = new Course("MATH101", "Discrete Mathematics");
$course4 = new Course("ENG101", "Technical Writing");

echo "<h3>Adding Courses:</h3>";
$student1->addCourse($course1);
$student1->addCourse($course2);
$student1->addCourse($course3);
$student1->addCourse($course4);

// Try to add duplicate course
echo "<br><h3>Trying to add duplicate course:</h3>";
$student1->addCourse($course1);

// Display student information
echo "<br>";
$student1->displayStudentInfo();

// Remove a course
echo "<h3>Removing a course:</h3>";
$student1->deleteCourse("MATH101");

// Display updated information
echo "<br>";
$student1->displayStudentInfo();

// Try to remove non-existent course
echo "<h3>Trying to remove non-existent course:</h3>";
$student1->deleteCourse("CS999");

// Final display
echo "<br>";
$student1->displayStudentInfo();

?>