<?php
session_start();
require_once '../config/database.php';
require_once '../classes/Project.php';
require_once '../classes/Message.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['project_id'])) {
    header('Location: ../auth/login.php');
    exit();
}

$projectClass = new Project($pdo);
$messageClass = new Message($pdo);

$project = $projectClass->getProjectById($_GET['project_id'], $_SESSION['user_id']);
if (!$project) {
    header('Location: index.php');
    exit();
}

// Determine receiver ID
$receiver_id = ($_SESSION['user_id'] == $project['client_id']) ? $project['freelancer_id'] : $project['client_id'];

// Handle message sending
if ($_POST && isset($_POST['send_message'])) {
    $message = trim($_POST['message']);
    $file_path = null;
    
    // Handle file upload
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/messages/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_name = time() . '_' . $_FILES['file']['name'];
        $file_path = $upload_dir . $file_name;
        
        if (move_uploaded_file($_FILES['file']['tmp_name'], $file_path)) {
            $file_path = 'uploads/messages/' . $file_name;
        } else {
            $file_path = null;
        }
    }
    
    if (!empty($message) || $file_path) {
        $messageClass->sendMessage($_GET['project_id'], $_SESSION['user_id'], $receiver_id, $message, $file_path);
        header('Location: messages.php?project_id=' . $_GET['project_id']);
        exit();
    }
}

$messages = $messageClass->getProjectMessages($_GET['project_id'], $_SESSION['user_id']);

// Mark messages as read
foreach ($messages as $msg) {
    if ($msg['receiver_id'] == $_SESSION['user_id'] && !$msg['is_read']) {
        $messageClass->markAsRead($msg['id'], $_SESSION['user_id']);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - <?php echo htmlspecialchars($project['title']); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="container">
        <div class="messages-container">
            <div class="messages-header">
                <div class="project-info">
                    <h1><?php echo htmlspecialchars($project['title']); ?></h1>
                    <p>Conversation with <?php 
                        echo ($_SESSION['user_id'] == $project['client_id']) 
                            ? htmlspecialchars($project['freelancer_name'] . ' ' . $project['freelancer_lastname'])
                            : htmlspecialchars($project['client_name'] . ' ' . $project['client_lastname']);
                    ?></p>
                </div>
                <a href="view.php?id=<?php echo $project['id']; ?>" class="btn btn-secondary">Back to Project</a>
            </div>
            
            <div class="messages-content">
                <div class="messages-list" id="messages-list">
                    <?php if (empty($messages)): ?>
                        <div class="no-messages">
                            <p>No messages yet. Start the conversation!</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($messages as $message): ?>
                            <div class="message <?php echo ($message['sender_id'] == $_SESSION['user_id']) ? 'sent' : 'received'; ?>">
                                <div class="message-content">
                                    <?php if (!empty($message['message'])): ?>
                                        <p><?php echo nl2br(htmlspecialchars($message['message'])); ?></p>
                                    <?php endif; ?>
                                    
                                    <?php if ($message['file_path']): ?>
                                        <div class="message-file">
                                            <a href="../<?php echo $message['file_path']; ?>" target="_blank" class="file-link">
                                                📎 <?php echo basename($message['file_path']); ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="message-meta">
                                    <span class="sender"><?php echo htmlspecialchars($message['sender_name'] . ' ' . $message['sender_lastname']); ?></span>
                                    <span class="time"><?php echo date('M j, Y g:i A', strtotime($message['created_at'])); ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <div class="message-form">
                    <form method="POST" enctype="multipart/form-data" id="message-form">
                        <div class="form-group">
                            <textarea name="message" placeholder="Type your message..." rows="3"></textarea>
                        </div>
                        <div class="form-actions">
                            <div class="file-upload">
                                <input type="file" name="file" id="file-input">
                                <label for="file-input" class="file-label">📎 Attach File</label>
                            </div>
                            <button type="submit" name="send_message" class="btn btn-primary">Send Message</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Auto-scroll to bottom of messages
        const messagesList = document.getElementById('messages-list');
        messagesList.scrollTop = messagesList.scrollHeight;
        
        // Auto-refresh messages every 30 seconds
        setInterval(function() {
            location.reload();
        }, 30000);
    </script>
    
    <?php include '../includes/footer.php'; ?>
</body>
</html>
