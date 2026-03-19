<?php
require_once 'config.php';

class Auth {
    private $conn;

    public function __construct($database) {
        $this->conn = $database;
    }

    public function register($username, $email, $password, $display_name) {
        // Validate input
        if (empty($username) || empty($email) || empty($password) || empty($display_name)) {
            return ['success' => false, 'message' => 'All fields are required'];
        }

        // Check if user exists
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            return ['success' => false, 'message' => 'Username or email already exists'];
        }

        // Hash password
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // Insert user
        $stmt = $this->conn->prepare("INSERT INTO users (username, email, password_hash, display_name) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $email, $password_hash, $display_name);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Registration successful'];
        } else {
            return ['success' => false, 'message' => 'Registration failed'];
        }
    }

    public function login($username, $password) {
        // Validate input
        if (empty($username) || empty($password)) {
            return ['success' => false, 'message' => 'Username and password are required'];
        }

        // Get user
        $stmt = $this->conn->prepare("SELECT id, username, password_hash, email FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 0) {
            return ['success' => false, 'message' => 'Invalid username or password'];
        }

        $user = $result->fetch_assoc();

        // Verify password
        if (!password_verify($password, $user['password_hash'])) {
            return ['success' => false, 'message' => 'Invalid username or password'];
        }

        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];

        return ['success' => true, 'message' => 'Login successful'];
    }

    public function logout() {
        session_destroy();
        return ['success' => true, 'message' => 'Logged out successfully'];
    }

    public function is_logged_in() {
        return isset($_SESSION['user_id']);
    }

    public function get_current_user() {
        if (!$this->is_logged_in()) {
            return null;
        }

        $stmt = $this->conn->prepare("SELECT id, username, email, display_name, bio, major, avatar_url FROM users WHERE id = ?");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }
}

// API Endpoints
$auth = new Auth($conn);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action == 'register') {
        $response = $auth->register(
            $_POST['username'] ?? '',
            $_POST['email'] ?? '',
            $_POST['password'] ?? '',
            $_POST['display_name'] ?? ''
        );
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    if ($action == 'login') {
        $response = $auth->login(
            $_POST['username'] ?? '',
            $_POST['password'] ?? ''
        );
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    if ($action == 'logout') {
        $response = $auth->logout();
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}
?>
