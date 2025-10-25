<?php
class Student {
    private $conn;
    private $table_name = "students";

    public $id;
    public $full_name;
    public $email;
    public $phone;
    public $gender;
    public $course;
    public $registration_date;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY registration_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . 
                " SET full_name=:full_name, email=:email, phone=:phone, gender=:gender, course=:course";
        
        $stmt = $this->conn->prepare($query);

        // Sanitize data
        $this->full_name = htmlspecialchars(strip_tags($this->full_name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->phone = htmlspecialchars(strip_tags($this->phone));
        $this->gender = htmlspecialchars(strip_tags($this->gender));
        $this->course = htmlspecialchars(strip_tags($this->course));

        // Bind parameters
        $stmt->bindParam(":full_name", $this->full_name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":phone", $this->phone);
        $stmt->bindParam(":gender", $this->gender);
        $stmt->bindParam(":course", $this->course);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {
            $this->full_name = $row['full_name'];
            $this->email = $row['email'];
            $this->phone = $row['phone'];
            $this->gender = $row['gender'];
            $this->course = $row['course'];
            $this->registration_date = $row['registration_date'];
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . 
                " SET full_name=:full_name, email=:email, phone=:phone, gender=:gender, course=:course 
                 WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);

        // Sanitize data
        $this->full_name = htmlspecialchars(strip_tags($this->full_name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->phone = htmlspecialchars(strip_tags($this->phone));
        $this->gender = htmlspecialchars(strip_tags($this->gender));
        $this->course = htmlspecialchars(strip_tags($this->course));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Bind parameters
        $stmt->bindParam(":full_name", $this->full_name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":phone", $this->phone);
        $stmt->bindParam(":gender", $this->gender);
        $stmt->bindParam(":course", $this->course);
        $stmt->bindParam(":id", $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Search and Filter Methods
    public function search($keywords) {
        $query = "SELECT * FROM " . $this->table_name . " 
                 WHERE full_name LIKE :keywords 
                    OR email LIKE :keywords 
                    OR phone LIKE :keywords 
                    OR course LIKE :keywords 
                 ORDER BY registration_date DESC";
        
        $stmt = $this->conn->prepare($query);
        
        $keywords = "%{$keywords}%";
        $stmt->bindParam(":keywords", $keywords);
        
        $stmt->execute();
        return $stmt;
    }

    public function filterByCourse($course) {
        $query = "SELECT * FROM " . $this->table_name . " 
                 WHERE course = :course 
                 ORDER BY registration_date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":course", $course);
        
        $stmt->execute();
        return $stmt;
    }

    public function filterByGender($gender) {
        $query = "SELECT * FROM " . $this->table_name . " 
                 WHERE gender = :gender 
                 ORDER BY registration_date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":gender", $gender);
        
        $stmt->execute();
        return $stmt;
    }

    public function getDistinctCourses() {
        $query = "SELECT DISTINCT course FROM " . $this->table_name . " WHERE course IS NOT NULL AND course != '' ORDER BY course";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getStudentCount() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    public function getGenderStats() {
        $query = "SELECT gender, COUNT(*) as count FROM " . $this->table_name . " GROUP BY gender";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Pagination Methods
    public function getPaginatedStudents($page = 1, $records_per_page = 5) {
        $offset = ($page - 1) * $records_per_page;
        
        $query = "SELECT * FROM " . $this->table_name . " 
                 ORDER BY registration_date DESC 
                 LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':limit', $records_per_page, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt;
    }

    public function countAll() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    public function countSearch($keywords) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " 
                 WHERE full_name LIKE :keywords 
                    OR email LIKE :keywords 
                    OR phone LIKE :keywords 
                    OR course LIKE :keywords";
        
        $stmt = $this->conn->prepare($query);
        $keywords = "%{$keywords}%";
        $stmt->bindParam(":keywords", $keywords);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    public function countFilteredByCourse($course) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " 
                 WHERE course = :course";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":course", $course);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    public function countFilteredByGender($gender) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " 
                 WHERE gender = :gender";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":gender", $gender);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?>