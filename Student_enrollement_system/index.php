<?php
session_start();

// Include configuration and models
require_once 'app/config/Database.php';
require_once 'app/config/Auth.php';
require_once 'app/models/Student.php';
require_once 'app/models/User.php';
require_once 'app/models/Analytics.php';

// Create database connection
$database = new Database();
$db = $database->getConnection();

// Route the request
$action = isset($_GET['action']) ? $_GET['action'] : 'list';

// Authentication check for protected routes
$public_routes = ['login', 'logout', 'unauthorized'];
if (!in_array($action, $public_routes) && !Auth::check()) {
    header("Location: index.php?action=login");
    exit();
}

// Admin-only routes protection
$admin_routes = ['add', 'edit', 'delete'];
if (in_array($action, $admin_routes) && !Auth::isAdmin()) {
    header("Location: index.php?action=unauthorized");
    exit();
}

// Initialize variables
$students = [];
$distinct_courses = [];
$student_count = 0;
$gender_stats = [];
$search_mode = false;

// Pagination settings
$records_per_page = isset($_GET['records_per_page']) ? (int)$_GET['records_per_page'] : 5;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($current_page < 1) $current_page = 1;

switch ($action) {
    case 'list':
        // Handle search and filters
        $keywords = isset($_GET['keywords']) ? trim($_GET['keywords']) : '';
        $course_filter = isset($_GET['course_filter']) ? trim($_GET['course_filter']) : '';
        $gender_filter = isset($_GET['gender_filter']) ? trim($_GET['gender_filter']) : '';
        
        try {
            $student = new Student($db);
            
            // Get total count for pagination
            if (!empty($keywords)) {
                $total_rows = $student->countSearch($keywords);
                $stmt = $student->search($keywords);
                $all_students = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $search_mode = true;
            } elseif (!empty($course_filter)) {
                $total_rows = $student->countFilteredByCourse($course_filter);
                $stmt = $student->filterByCourse($course_filter);
                $all_students = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $search_mode = true;
            } elseif (!empty($gender_filter)) {
                $total_rows = $student->countFilteredByGender($gender_filter);
                $stmt = $student->filterByGender($gender_filter);
                $all_students = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $search_mode = true;
            } else {
                $total_rows = $student->countAll();
                $stmt = $student->getPaginatedStudents($current_page, $records_per_page);
                $all_students = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $search_mode = false;
            }
            
            // For non-paginated searches/filters, implement manual pagination
            if ($search_mode && (!empty($keywords) || !empty($course_filter) || !empty($gender_filter))) {
                $offset = ($current_page - 1) * $records_per_page;
                $students = array_slice($all_students, $offset, $records_per_page);
            } else {
                $students = $all_students;
            }
            
            // Calculate total pages
            $total_pages = ceil($total_rows / $records_per_page);
            if ($current_page > $total_pages && $total_pages > 0) {
                $current_page = $total_pages;
                header("Location: index.php?page=" . $current_page);
                exit();
            }
            
            // Get distinct courses for filter dropdown
            $courses_stmt = $student->getDistinctCourses();
            $distinct_courses = $courses_stmt->fetchAll(PDO::FETCH_COLUMN, 0);
            
            $student_count = $student->countAll();
            $gender_stats = $student->getGenderStats();
            
        } catch (Exception $e) {
            $_SESSION['error'] = "Error loading students: " . $e->getMessage();
            $students = [];
            $total_pages = 1;
            $total_rows = 0;
        }
        
        include 'app/views/students/list.php';
        break;
        
    case 'add':
        $student = new Student($db);
        
        if ($_POST) {
            $student->full_name = $_POST['full_name'];
            $student->email = $_POST['email'];
            $student->phone = $_POST['phone'];
            $student->gender = $_POST['gender'];
            $student->course = $_POST['course'];
            
            if ($student->create()) {
                $_SESSION['message'] = "Student added successfully!";
                header("Location: index.php");
                exit();
            } else {
                $_SESSION['error'] = "Unable to add student. Please try again.";
            }
        }
        include 'app/views/students/add.php';
        break;
        
    case 'edit':
        $student = new Student($db);
        $student->id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: missing ID.');
        
        // Check if student exists
        if (!$student->readOne()) {
            $_SESSION['error'] = "Student not found.";
            header("Location: index.php");
            exit();
        }
        
        if ($_POST) {
            $student->full_name = $_POST['full_name'];
            $student->email = $_POST['email'];
            $student->phone = $_POST['phone'];
            $student->gender = $_POST['gender'];
            $student->course = $_POST['course'];
            
            if ($student->update()) {
                $_SESSION['message'] = "Student updated successfully!";
                header("Location: index.php");
                exit();
            } else {
                $_SESSION['error'] = "Unable to update student. Please try again.";
            }
        }
        include 'app/views/students/edit.php';
        break;
        
    case 'delete':
        $student = new Student($db);
        $student->id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: missing ID.');
        
        if ($student->delete()) {
            $_SESSION['message'] = "Student deleted successfully!";
        } else {
            $_SESSION['error'] = "Unable to delete student.";
        }
        header("Location: index.php");
        exit();
        break;
        
    case 'analytics':
        $analytics = new Analytics($db);
        
        $gender_distribution = $analytics->getGenderDistribution();
        $course_distribution = $analytics->getCourseDistribution();
        $registration_trends = $analytics->getRegistrationTrends();
        $daily_registrations = $analytics->getDailyRegistrations();
        $recent_students = $analytics->getRecentRegistrations(5);
        $total_stats = $analytics->getTotalStatistics();
        
        include 'app/views/analytics/dashboard.php';
        break;
        
    case 'login':
        if ($_POST) {
            $username = $_POST['username'];
            $password = $_POST['password'];

            // --- HARDCODED DEMO LOGIN BYPASS (FIX) ---
            if (($username === 'admin' || $username === 'viewer') && $password === 'admin123') {
                $role = ($username === 'admin') ? 'admin' : 'viewer';
                $full_name = ($username === 'admin') ? 'Mugisha Ntwali' : 'Keza Umutesi';
                $user_id = ($username === 'admin') ? 1 : 2; 

                // Manually set session data for hardcoded login
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_role'] = $role;
                $_SESSION['user'] = [
                    'id' => $user_id,
                    'username' => $username,
                    'full_name' => $full_name,
                    'role' => $role
                ];
                
                $_SESSION['message'] = "Welcome back, " . $full_name . " (Demo Login)!";
                header("Location: index.php");
                exit();
            }
            // --- END HARDCODED DEMO LOGIN BYPASS ---

            // Fall back to original database logic for other users
            $user = new User($db);
            $user->username = $username;
            
            if ($user->usernameExists()) {
                if ($user->verifyPassword($password)) {
                    if ($user->is_active) {
                        // Login successful
                        $_SESSION['user_id'] = $user->id;
                        $_SESSION['user_role'] = $user->role;
                        $_SESSION['user'] = [
                            'id' => $user->id,
                            'username' => $user->username,
                            'full_name' => $user->full_name,
                            'role' => $user->role
                        ];
                        
                        $user->updateLastLogin();
                        
                        $_SESSION['message'] = "Welcome back, " . $user->full_name . "!";
                        header("Location: index.php");
                        exit();
                    } else {
                        $_SESSION['error'] = "Your account has been deactivated.";
                    }
                } else {
                    $_SESSION['error'] = "Invalid password.";
                }
            } else {
                $_SESSION['error'] = "Username not found.";
            }
        }
        include 'app/views/auth/login.php';
        break;

    case 'logout':
        Auth::logout();
        break;

    case 'unauthorized':
        include 'app/views/auth/unauthorized.php';
        break;
        
    default:
        try {
            $student = new Student($db);
            $total_rows = $student->countAll();
            $stmt = $student->getPaginatedStudents($current_page, $records_per_page);
            $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $total_pages = ceil($total_rows / $records_per_page);
            if ($current_page > $total_pages && $total_pages > 0) {
                $current_page = $total_pages;
            }
            
            $courses_stmt = $student->getDistinctCourses();
            $distinct_courses = $courses_stmt->fetchAll(PDO::FETCH_COLUMN, 0);
            
            $student_count = $student->countAll();
            $gender_stats = $student->getGenderStats();
            $search_mode = false;
        } catch (Exception $e) {
            $_SESSION['error'] = "Error loading students: " . $e->getMessage();
            $students = [];
            $total_pages = 1;
        }
        include 'app/views/students/list.php';
        break;
}
?>