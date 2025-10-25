<?php
class StudentController {
    private $studentModel;

    public function __construct($db) {
        $this->studentModel = new Student($db);
    }

    public function list() {
        $stmt = $this->studentModel->read();
        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
        include 'app/views/students/list.php';
    }

    public function add() {
        if ($_POST) {
            $this->studentModel->full_name = $_POST['full_name'];
            $this->studentModel->email = $_POST['email'];
            $this->studentModel->phone = $_POST['phone'];
            $this->studentModel->gender = $_POST['gender'];
            $this->studentModel->course = $_POST['course'];
            
            if ($this->studentModel->create()) {
                header("Location: index.php?action=list");
                exit();
            } else {
                echo "<div class='alert alert-danger'>Unable to create student.</div>";
            }
        }
        include 'app/views/students/add.php';
    }

    public function edit() {
        $this->studentModel->id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: missing ID.');
        
        if ($_POST) {
            $this->studentModel->full_name = $_POST['full_name'];
            $this->studentModel->email = $_POST['email'];
            $this->studentModel->phone = $_POST['phone'];
            $this->studentModel->gender = $_POST['gender'];
            $this->studentModel->course = $_POST['course'];
            
            if ($this->studentModel->update()) {
                header("Location: index.php?action=list");
                exit();
            } else {
                echo "<div class='alert alert-danger'>Unable to update student.</div>";
            }
        } else {
            $this->studentModel->readOne();
        }
        include 'app/views/students/edit.php';
    }

    public function delete() {
        $this->studentModel->id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: missing ID.');
        
        if ($this->studentModel->delete()) {
            header("Location: index.php?action=list");
            exit();
        } else {
            die('Unable to delete student.');
        }
    }
}
?>