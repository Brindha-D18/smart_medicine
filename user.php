<?php
require_once 'Database.php';

class User {
    private $db;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->db = new Database();
    }

    public function register($username, $email, $password) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        if ($this->emailExists($email)) {
            return "Email already registered!";
        }

        $sql = "INSERT INTO user_login (username, email, password) VALUES (?, ?, ?)";
        $stmt = $this->db->conn->prepare($sql);

        if (!$stmt) {
            error_log("Database error: " . $this->db->conn->error);
            return "Database error!";
        }

        $stmt->bind_param("sss", $username, $email, $hashedPassword);
        return $stmt->execute() ? true : "Error during registration!";
    }

    public function login($email, $password) {
        if (session_status() === PHP_SESSION_NONE) { 
            session_start();
        }

        $sql = "SELECT id, username, password FROM user_login WHERE email = ?";
        $stmt = $this->db->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                error_log("User logged in successfully, User ID: " . $_SESSION['user_id']);
                return true;
            }
        }
        return "Invalid email or password!";
    }

    public function logout() {
        session_start();
        session_unset();
        session_destroy();
        setcookie(session_name(), '', time() - 3600, '/');
        error_log("User logged out successfully.");
        header("Location: auth-login.php");
        exit();
    }

    private function emailExists($email) {
        $sql = "SELECT id FROM user_login WHERE email = ?";
        $stmt = $this->db->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        return $stmt->num_rows > 0;
    }
}
?>
