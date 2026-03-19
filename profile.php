<?php
require_once 'config.php';

class Profile {
    private $conn;

    public function __construct($database) {
        $this->conn = $database;
    }

    public function update_profile($user_id, $display_name, $bio, $major, $avatar_url) {
        $stmt = $this->conn->prepare("UPDATE users SET display_name = ?, bio = ?, major = ?, avatar_url = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $display_name, $bio, $major, $avatar_url, $user_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Profile updated successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to update profile'];
        }
    }

    public function get_profile($user_id) {
        $stmt = $this->conn->prepare("SELECT id, username, email, display_name, bio, major, avatar_url, created_at FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }

    public function get_all_profiles() {
        $stmt = $this->conn->prepare("SELECT id, username, display_name, bio, major, avatar_url FROM users");
        $stmt->execute();
        $result = $stmt->get_result();

        $profiles = [];
        while ($row = $result->fetch_assoc()) {
            $profiles[] = $row;
        }

        return $profiles;
    }

    public function handle_avatar_upload($user_id, $file) {
        $target_dir = "uploads/";
        
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }

        $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array(strtolower($file_extension), $allowed_extensions)) {
            return ['success' => false, 'message' => 'Invalid file format'];
        }

        $new_filename = $user_id . "_avatar_" . time() . "." . $file_extension;
        $target_file = $target_dir . $new_filename;

        if (move_uploaded_file($file['tmp_name'], $target_file)) {
            $stmt = $this->conn->prepare("UPDATE users SET avatar_url = ? WHERE id = ?");
            $stmt->bind_param("si", $target_file, $user_id);

            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Avatar uploaded successfully', 'url' => $target_file];
            } else {
                return ['success' => false, 'message' => 'Failed to save avatar URL'];
            }
        } else {
            return ['success' => false, 'message' => 'Failed to upload avatar'];
        }
    }
}

// API Endpoints
if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$profile = new Profile($conn);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action == 'update_profile') {
        $response = $profile->update_profile(
            $_SESSION['user_id'],
            $_POST['display_name'] ?? '',
            $_POST['bio'] ?? '',
            $_POST['major'] ?? '',
            $_POST['avatar_url'] ?? ''
        );
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    if ($action == 'upload_avatar' && isset($_FILES['avatar'])) {
        $response = $profile->handle_avatar_upload($_SESSION['user_id'], $_FILES['avatar']);
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if ($_GET['action'] ?? '' == 'get_profile') {
        $user_id = $_GET['user_id'] ?? $_SESSION['user_id'];
        $profile_data = $profile->get_profile($user_id);
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'data' => $profile_data]);
        exit;
    }

    if ($_GET['action'] ?? '' == 'get_all_profiles') {
        $profiles = $profile->get_all_profiles();
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'data' => $profiles]);
        exit;
    }
}
?>
