<?php
/**
 * Department Model
 * Handles database operations for departments
 */

require_once __DIR__ . '/../Config/Database.php';

class Dashboard {
    private $connection;

    public function __construct() {
        $database = new Database();
        $this->connection = $database->connect();
    }
    /**
     * COUNT ALL DEPARTMENTS
     */
    public function getCountDepartment(){
        $query = "SELECT COUNT(*) as department_count FROM departments";
        $result = $this->connection->query($query);
        if (!$result) {
            return false;
        }
        $row = $result->fetch_assoc();
        return $row['department_count'];
    }

    /**
     * COUNT ALL COURSES
     */ 
    public function getCountCourse(){
        $query = "SELECT COUNT(*) as course_count FROM courses";
        $result = $this->connection->query($query);
        if (!$result) {
            return false;
        }
        $row = $result->fetch_assoc();
        return $row['course_count'];
    }

    // COUNT TOTAL NUMBER OF STUDENTS
    public function getCountStudent(){
        $query = "SELECT COUNT(*) as student_count FROM students";
        $result = $this->connection->query($query);
        if (!$result) {
            return false;
        }
        $row = $result->fetch_assoc();
        return $row['student_count'];
    }

    public function getCountUser(){
        $query = "SELECT COUNT(*) as user_count FROM users";
        $result = $this->connection->query($query);
        if (!$result) {
            return false;
        }
        $row = $result->fetch_assoc();
        return $row['user_count'];
    }


   
}
?>
