<?php
include '../includes/header.php';
require_once '../includes/auth_functions.php';
requireLogin();
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$user_id = $_SESSION['user_id'];
$user_type = $_SESSION['user_type'];

// Get conversations
if ($user_type === 'client') {
    $query = "SELECT c.*, u.name as caregiver_name, u.profile_image 
              FROM conversations c 
              JOIN users u ON c.caregiver_id = u.id 
              WHERE c.client_id = ? 
              ORDER BY c.updated_at DESC";
} else {
    $query = "SELECT c.*, u.name as client_name, u.profile_image 
              FROM conversations c 
              JOIN users u ON c.client_id = u.id 
              WHERE c.caregiver_id = ? 
              ORDER BY c.updated_at DESC";
}

$stmt = $db->prepare($query);
$stmt->execute([$user_id]);
$conversations = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get specific conversation
$current_conversation = null;
$messages = [];

if (isset($_GET['conversation_id'])) {
    $conv_id = $_GET['conversation_id'];
    $query = "SELECT * FROM conversations WHERE id = ? AND (client_id = ? OR caregiver_id = ?)";
    $stmt = $db->prepare($query);
    $stmt->execute([$conv_id, $user_id, $user_id]);
    $current_conversation = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($current_conversation) {
        // Get messages
        $query = "SELECT m.*, u.name as sender_name, u.user_type 
                  FROM messages m 
                  JOIN users u ON m.sender_id = u.id 
                  WHERE m.conversation_id = ? 
                  ORDER BY m.created_at ASC";
        $stmt = $db->prepare($query);
        $stmt->execute([$conv_id]);
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Mark messages as read
        $updateQuery = "UPDATE messages SET read_status = 1 WHERE conversation_id = ? AND sender_id != ?";
        $updateStmt = $db->prepare($updateQuery);
        $updateStmt->execute([$conv_id, $user_id]);
    }
}

// Handle new message
if ($_POST && isset($_POST['send_message']) && $current_conversation) {
    $message = sanitizeInput($_POST['message']);
    
    $query = "INSERT INTO messages (conversation_id, sender_id, message) VALUES (?, ?, ?)";
    $stmt = $db->prepare($query);
    
    if ($stmt->execute([$current_conversation['id'], $user_id, $message])) {
        // Update conversation timestamp
        $updateQuery = "UPDATE conversations SET updated_at = NOW() WHERE id = ?";
        $updateStmt = $db->prepare($updateQuery);
        $updateStmt->execute([$current_conversation['id']]);
        
        header("Location: messages.php?conversation_id=" . $current_conversation['id']);
        exit;
    }
}
?>

<div class="container" style="margin-top: 100px;">
    <h1>Messages</h1>
    
    <div class="messages-container" style="display: grid; grid-template-columns: 300px 1fr; gap: 2rem; height: 70vh;">
        <!-- Conversations List -->
        <div class="conversations-list" style="background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden;">
            <div style="padding: 1.5rem; border-bottom: 1px solid #eee;">
                <h3 style="margin: 0;">Conversations</h3>
            </div>
            <div style="max-height: calc(70vh - 80px); overflow-y: auto;">
                <?php foreach ($conversations as $conv): ?>
                    <a href="messages.php?conversation_id=<?= $conv['id'] ?>" 
                       style="display: block; padding: 1rem; border-bottom: 1px solid #eee; text-decoration: none; color: inherit; 
                              <?= $current_conversation && $current_conversation['id'] == $conv['id'] ? 'background: #f8f9fa;' : '' ?>">
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <div style="width: 40px; height: 40px; background: #2c7873; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                                <i class="fas fa-user"></i>
                            </div>
                            <div style="flex: 1;">
                                <h4 style="margin: 0 0 0.25rem 0; font-size: 1rem;">
                                    <?= htmlspecialchars($user_type === 'client' ? $conv['caregiver_name'] : $conv['client_name']) ?>
                                </h4>
                                <p style="margin: 0; color: #666; font-size: 0.9rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    Last message preview...
                                </p>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
                
                <?php if (empty($conversations)): ?>
                    <div style="padding: 2rem; text-align: center; color: #666;">
                        <i class="fas fa-comments" style="font-size: 2rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                        <p>No conversations yet</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Messages Area -->
        <div class="messages-area" style="background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: flex; flex-direction: column;">
            <?php if ($current_conversation): ?>
                <?php 
                $other_party_name = $user_type === 'client' ? 
                    htmlspecialchars($current_conversation['caregiver_name']) : 
                    htmlspecialchars($current_conversation['client_name']);
                ?>
                
                <div style="padding: 1.5rem; border-bottom: 1px solid #eee;">
                    <h3 style="margin: 0;"><?= $other_party_name ?></h3>
                </div>
                
                <div id="messages-container" style="flex: 1; padding: 1rem; overflow-y: auto; max-height: 400px;">
                    <?php foreach ($messages as $message): ?>
                        <div class="message <?= $message['sender_id'] == $user_id ? 'message-sent' : 'message-received' ?>" 
                             style="margin-bottom: 1rem; display: flex; <?= $message['sender_id'] == $user_id ? 'justify-content: flex-end;' : 'justify-content: flex-start;' ?>">
                            <div style="max-width: 70%; background: <?= $message['sender_id'] == $user_id ? '#2c7873' : '#f1f1f1' ?>; 
                                      color: <?= $message['sender_id'] == $user_id ? 'white' : '#333' ?>; 
                                      padding: 0.75rem 1rem; border-radius: 18px; 
                                      <?= $message['sender_id'] == $user_id ? 'border-bottom-right-radius: 4px;' : 'border-bottom-left-radius: 4px;' ?>">
                                <p style="margin: 0;"><?= nl2br(htmlspecialchars($message['message'])) ?></p>
                                <small style="opacity: 0.7; font-size: 0.8rem;">
                                    <?= date('g:i A', strtotime($message['created_at'])) ?>
                                </small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <?php if (empty($messages)): ?>
                        <div style="text-align: center; color: #666; padding: 2rem;">
                            <p>No messages yet. Start the conversation!</p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div style="padding: 1.5rem; border-top: 1px solid #eee;">
                    <form method="POST" id="message-form">
                        <div style="display: flex; gap: 1rem;">
                            <input type="text" name="message" placeholder="Type your message..." 
                                   style="flex: 1; padding: 0.75rem; border: 1px solid #ddd; border-radius: 25px;"
                                   required>
                            <button type="submit" name="send_message" 
                                    style="background: #2c7873; color: white; border: none; border-radius: 50%; width: 50px; height: 50px; cursor: pointer;">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                </div>
                
                <script>
                // Auto-scroll to bottom of messages
                const messagesContainer = document.getElementById('messages-container');
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
                
                // Auto-refresh messages every 5 seconds
                setInterval(function() {
                    fetch('ajax/get-messages.php?conversation_id=<?= $current_conversation['id'] ?>')
                        .then(response => response.text())
                        .then(data => {
                            // Update messages (simplified - in real app, you'd update only new messages)
                            window.location.reload();
                        });
                }, 5000);
                </script>
                
            <?php else: ?>
                <div style="flex: 1; display: flex; align-items: center; justify-content: center; color: #666;">
                    <div style="text-align: center;">
                        <i class="fas fa-comments" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                        <p>Select a conversation to start messaging</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>