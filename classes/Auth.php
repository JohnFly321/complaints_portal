<?php
class Auth {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Handle User Registration
    public function register($data) {
        foreach (['matric_no', 'full_name', 'email', 'password', 'role', 'department'] as $field) {
            if (!isset($data[$field]) || !is_string($data[$field])) {
                return false;
            }
        }

        $matric = trim(strip_tags($data['matric_no']));
        $name = trim(strip_tags($data['full_name']));
        $email = strtolower(trim($data['email']));
        $role = $data['role'];
        $dept = trim(strip_tags($data['department']));
        $password = $data['password'];

        if ($matric === '' || $name === '' || $dept === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || !in_array($role, ['student', 'staff'], true) || strlen($password) < 8) {
            return false;
        }

        $query = "INSERT INTO users (matric_no, full_name, email, password, role, department) 
                  VALUES (:matric_no, :full_name, :email, :password, :role, :department)";
        $stmt = $this->conn->prepare($query);
        try {
            return $stmt->execute([
                ':matric_no' => $matric,
                ':full_name' => $name,
                ':email' => $email,
                ':password' => password_hash($password, PASSWORD_DEFAULT),
                ':role' => $role,
                ':department' => $dept
            ]);
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                return false;
            }
            throw $exception;
        }
    }

    // Handle User Login
    public function login($email, $password) {
        $email = trim($email);
        $query = "SELECT id, matric_no, full_name, email, password, role, department FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':email' => $email]);

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch();
            // Verify password
            if (password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['matric_no'] = $user['matric_no'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['department'] = $user['department'];
                return true;
            }
        }
        return false;
    }

    // Logout and destroy session
    public function logout() {
        session_unset();
        session_destroy();
        header("Location: " . BASE_URL . "login.php");
        exit;
    }

    // Check if user is logged in
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    // Restrict page access based on roles
    public function checkRole($allowed_roles) {
        if (!$this->isLoggedIn()) {
            header("Location: " . BASE_URL . "login.php");
            exit;
        }
        if (!in_array($_SESSION['role'], $allowed_roles)) {
            header("Location: " . BASE_URL . "index.php?error=unauthorized");
            exit;
        }
    }
}
?>