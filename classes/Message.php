<?php
class Message {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    public function sendMessage($project_id, $sender_id, $receiver_id, $message, $file_path = null) {
        $stmt = $this->db->prepare("
            INSERT INTO messages (project_id, sender_id, receiver_id, message, file_path, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        return $stmt->execute([$project_id, $sender_id, $receiver_id, $message, $file_path]);
    }
    
    public function getProjectMessages($project_id, $user_id) {
        $stmt = $this->db->prepare("
            SELECT m.*, 
                   s.first_name as sender_name, s.last_name as sender_lastname,
                   r.first_name as receiver_name, r.last_name as receiver_lastname
            FROM messages m
            JOIN users s ON m.sender_id = s.id
            JOIN users r ON m.receiver_id = r.id
            JOIN projects p ON m.project_id = p.id
            WHERE m.project_id = ? AND (p.client_id = ? OR p.freelancer_id = ?)
            ORDER BY m.created_at ASC
        ");
        $stmt->execute([$project_id, $user_id, $user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function markAsRead($message_id, $user_id) {
        $stmt = $this->db->prepare("
            UPDATE messages 
            SET is_read = 1 
            WHERE id = ? AND receiver_id = ?
        ");
        return $stmt->execute([$message_id, $user_id]);
    }
    
    public function getUnreadCount($user_id) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count 
            FROM messages 
            WHERE receiver_id = ? AND is_read = 0
        ");
        $stmt->execute([$user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'];
    }
}
?>
