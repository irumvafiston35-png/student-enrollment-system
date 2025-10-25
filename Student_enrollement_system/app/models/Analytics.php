<?php
class Analytics {
    private $conn;
    private $table_name = "students";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get student count by course
    public function getStudentsByCourse() {
        $query = "SELECT course, COUNT(*) as count 
                  FROM " . $this->table_name . " 
                  WHERE course IS NOT NULL AND course != ''
                  GROUP BY course 
                  ORDER BY count DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get student count by gender
    public function getStudentsByGender() {
        $query = "SELECT gender, COUNT(*) as count 
                  FROM " . $this->table_name . " 
                  WHERE gender IS NOT NULL 
                  GROUP BY gender 
                  ORDER BY count DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get registration trends (last 6 months)
    public function getRegistrationTrends() {
        $query = "SELECT 
                    DATE_FORMAT(registration_date, '%Y-%m') as month,
                    COUNT(*) as count
                  FROM " . $this->table_name . " 
                  WHERE registration_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                  GROUP BY DATE_FORMAT(registration_date, '%Y-%m')
                  ORDER BY month ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get daily registrations (last 30 days)
    public function getDailyRegistrations() {
        $query = "SELECT 
                    DATE(registration_date) as date,
                    COUNT(*) as count
                  FROM " . $this->table_name . " 
                  WHERE registration_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                  GROUP BY DATE(registration_date)
                  ORDER BY date ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get top courses
    public function getTopCourses($limit = 5) {
        $query = "SELECT course, COUNT(*) as count 
                  FROM " . $this->table_name . " 
                  WHERE course IS NOT NULL AND course != ''
                  GROUP BY course 
                  ORDER BY count DESC 
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get recent registrations
    public function getRecentRegistrations($limit = 5) {
        $query = "SELECT id, full_name, email, course, registration_date 
                  FROM " . $this->table_name . " 
                  ORDER BY registration_date DESC 
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get gender distribution for chart
    public function getGenderDistribution() {
        $query = "SELECT 
                    gender,
                    COUNT(*) as count,
                    ROUND((COUNT(*) * 100.0 / (SELECT COUNT(*) FROM " . $this->table_name . ")), 1) as percentage
                  FROM " . $this->table_name . " 
                  WHERE gender IS NOT NULL 
                  GROUP BY gender";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get course distribution for chart
    public function getCourseDistribution() {
        $query = "SELECT 
                    course,
                    COUNT(*) as count,
                    ROUND((COUNT(*) * 100.0 / (SELECT COUNT(*) FROM " . $this->table_name . ")), 1) as percentage
                  FROM " . $this->table_name . " 
                  WHERE course IS NOT NULL AND course != ''
                  GROUP BY course 
                  ORDER BY count DESC 
                  LIMIT 10";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get total statistics
    public function getTotalStatistics() {
        $query = "SELECT 
                    COUNT(*) as total_students,
                    COUNT(DISTINCT course) as total_courses,
                    COUNT(DISTINCT gender) as total_genders,
                    MAX(registration_date) as last_registration,
                    MIN(registration_date) as first_registration
                  FROM " . $this->table_name;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>