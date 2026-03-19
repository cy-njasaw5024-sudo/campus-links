<?php
require_once 'config.php';

class Chat {
    private $conn;

    public function __construct($database) {
        $this->conn = $database;
    }

    public function send_message($user_id, $message) {
        if (empty($message)) {
            return ['success' => false, 'message' => 'Message cannot be empty'];
        }

        $message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
        
        $stmt = $this->conn->prepare("INSERT INTO messages (user_id, message) VALUES (?, ?)");
        $stmt->bind_param("is", $user_id, $message);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Message sent', 'id' => $stmt->insert_id];
        } else {
            return ['success' => false, 'message' => 'Failed to send message'];
        }
    }

    public function get_messages($limit = 50, $offset = 0) {
        $stmt = $this->conn->prepare("
            SELECT m.id, m.message, m.created_at, u.id as user_id, u.username, u.display_name, u.avatar_url
            FROM messages m
            JOIN users u ON m.user_id = u.id
            ORDER BY m.created_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->bind_param("ii", $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();

        $messages = [];
        while ($row = $result->fetch_assoc()) {
            $messages[] = $row;
        }

        // Reverse to get chronological order
        return array_reverse($messages);
    }

    public function delete_message($message_id, $user_id) {
        $stmt = $this->conn->prepare("DELETE FROM messages WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $message_id, $user_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Message deleted'];
        } else {
            return ['success' => false, 'message' => 'Failed to delete message'];
        }
    }

    public function get_message_count() {
        $result = $this->conn->query("SELECT COUNT(*) as count FROM messages");
        $row = $result->fetch_assoc();
        return $row['count'];
    }
}

// API Endpoints
if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$chat = new Chat($conn);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action == 'send_message') {
        $response = $chat->send_message(
            $_SESSION['user_id'],
            $_POST['message'] ?? ''
        );
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    if ($action == 'delete_message') {
        $response = $chat->delete_message(
            $_POST['message_id'] ?? 0,
            $_SESSION['user_id']
        );
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $action = $_GET['action'] ?? '';

    if ($action == 'get_messages') {
        $limit = intval($_GET['limit'] ?? 50);
        $offset = intval($_GET['offset'] ?? 0);
        $messages = $chat->get_messages($limit, $offset);
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'data' => $messages]);
        exit;
    }

    if ($action == 'get_count') {
        $count = $chat->get_message_count();
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'count' => $count]);
        exit;
    }
}
?>
