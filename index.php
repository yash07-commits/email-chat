<?php
include 'config.php';
requireLogin(); // Login nai to login page par jase

$current_user = $_SESSION['username'];
$current_name = $_SESSION['full_name'];

$query = "SELECT * FROM users WHERE username != '$current_user'";
$users_result = mysqli_query($conn, $query);

$chat_with = isset($_GET['chat']) ? $_GET['chat'] : '';

if($chat_with) {
    $chat_with_clean = mysqli_real_escape_string($conn, $chat_with);
    mysqli_query($conn, "UPDATE messages SET is_read = 1 
                         WHERE from_user = '$chat_with_clean' AND to_user = '$current_user'");
}

$chat_user = null;
if($chat_with) {
    $chat_user = getUser($chat_with);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - <?php echo htmlspecialchars($current_name); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:Arial;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);min-height:100vh;display:flex;justify-content:center;align-items:center;padding:20px;}
        .chat-container{width:100%;max-width:1200px;height:85vh;background:white;border-radius:20px;display:flex;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,0.3);}
        .sidebar{width:300px;background:#1a1a2e;color:white;display:flex;flex-direction:column;}
        .user-info{padding:20px;background:rgba(255,255,255,0.1);border-bottom:1px solid rgba(255,255,255,0.1);}
        .user-info h3{margin-bottom:5px;}
        .user-info p{font-size:0.8em;opacity:0.7;}
        .users-list{flex:1;overflow-y:auto;}
        .user-item{padding:15px 20px;display:flex;align-items:center;gap:15px;cursor:pointer;transition:0.3s;border-bottom:1px solid rgba(255,255,255,0.1);}
        .user-item:hover{background:rgba(255,255,255,0.1);}
        .user-item.active{background:#e94560;}
        .user-avatar{width:45px;height:45px;background:#667eea;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:bold;font-size:1.2em;}
        .user-details{flex:1;}
        .user-name{font-weight:bold;}
        .user-email{font-size:0.7em;opacity:0.7;}
        .unread-badge{background:#e94560;padding:2px 8px;border-radius:10px;font-size:0.7em;}
        .chat-area{flex:1;display:flex;flex-direction:column;}
        .chat-header{background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:white;padding:20px;}
        .messages{flex:1;padding:20px;overflow-y:auto;background:#f5f5f5;}
        .message{margin-bottom:15px;display:flex;}
        .message.sent{justify-content:flex-end;}
        .message-bubble{max-width:60%;padding:10px 15px;border-radius:18px;}
        .message.sent .message-bubble{background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:white;}
        .message.received .message-bubble{background:white;border:1px solid #ddd;}
        .message-time{font-size:0.7em;margin-top:5px;opacity:0.7;}
        .input-area{padding:20px;background:white;border-top:1px solid #ddd;display:flex;gap:10px;}
        .input-area input{flex:1;padding:12px;border:1px solid #ddd;border-radius:25px;outline:none;font-size:1em;}
        .input-area button{padding:12px 25px;background:#667eea;color:white;border:none;border-radius:25px;cursor:pointer;font-size:1em;}
        .empty-chat{text-align:center;padding:40px;color:#999;}
        a{text-decoration:none;}
        .toast{position:fixed;bottom:20px;right:20px;background:#00C851;color:white;padding:10px 20px;border-radius:10px;z-index:1000;}
        .logout-btn{background:#ff4444;color:white;border:none;padding:10px;margin:10px;border-radius:10px;cursor:pointer;}
    </style>
</head>
<body>
<div class="chat-container">
    <div class="sidebar">
        <div class="user-info">
            <h3><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($current_name); ?></h3>
            <p>@<?php echo htmlspecialchars($current_user); ?></p>
        </div>
        
        <div class="users-list">
            <h4 style="padding:15px;"><i class="fas fa-users"></i> Contacts</h4>
            <?php if(mysqli_num_rows($users_result) > 0): ?>
                <?php while($user = mysqli_fetch_assoc($users_result)): 
                    $unread_query = "SELECT COUNT(*) as count FROM messages 
                                     WHERE from_user = '{$user['username']}' 
                                     AND to_user = '$current_user' 
                                     AND is_read = 0";
                    $unread_result = mysqli_query($conn, $unread_query);
                    $unread = mysqli_fetch_assoc($unread_result)['count'];
                ?>
                    <a href="?chat=<?php echo $user['username']; ?>">
                        <div class="user-item <?php echo ($chat_with == $user['username']) ? 'active' : ''; ?>">
                            <div class="user-avatar">
                                <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                            </div>
                            <div class="user-details">
                                <div class="user-name"><?php echo htmlspecialchars($user['full_name']); ?></div>
                                <div class="user-email">@<?php echo htmlspecialchars($user['username']); ?></div>
                            </div>
                            <?php if($unread > 0): ?>
                                <div class="unread-badge"><?php echo $unread; ?></div>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="text-align:center;padding:40px;color:#999;">
                    <i class="fas fa-user-plus" style="font-size:48px;margin-bottom:10px;"></i>
                    <p>No contacts yet</p>
                    <small>Ask other users to register first</small>
                </div>
            <?php endif; ?>
        </div>
        
        <a href="logout.php">
            <button class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </a>
    </div>
    
    <div class="chat-area">
        <?php if($chat_with && $chat_user): ?>
            <div class="chat-header">
                <h3><i class="fas fa-comment"></i> Chat with <?php echo htmlspecialchars($chat_user['full_name']); ?></h3>
                <p>@<?php echo htmlspecialchars($chat_with); ?></p>
            </div>
            
            <div class="messages" id="messages">
                <div style="text-align:center;padding:20px;">💬 No messages yet</div>
            </div>
            
            <div class="input-area">
                <input type="text" id="messageInput" placeholder="Type your message..." autocomplete="off">
                <button id="sendBtn"><i class="fas fa-paper-plane"></i> Send</button>
            </div>
        <?php else: ?>
            <div class="empty-chat" style="flex:1;display:flex;flex-direction:column;justify-content:center;">
                <i class="fas fa-comments" style="font-size:64px;margin-bottom:20px;"></i>
                <h3>Select a contact to start chatting</h3>
                <p>Choose a user from the left sidebar</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if($chat_with && $chat_user): ?>
<script>
const currentUser = '<?php echo $current_user; ?>';
let chatWith = '<?php echo $chat_with; ?>';
let lastMessageId = 0;

function loadMessages() {
    if(!chatWith) return;
    
    $.ajax({
        url: 'get_messages.php',
        method: 'POST',
        data: { chat_with: chatWith, last_id: lastMessageId },
        dataType: 'json',
        success: function(response) {
            if(response.success && response.messages && response.messages.length > 0) {
                let container = $('#messages');
                response.messages.forEach(msg => {
                    let isSent = (msg.from_user === currentUser);
                    let html = `<div class="message ${isSent ? 'sent' : 'received'}">
                        <div class="message-bubble">
                            <div>${msg.message}</div>
                            <div class="message-time">${msg.time}</div>
                        </div>
                    </div>`;
                    if(container.html() === '💬 No messages yet') {
                        container.html(html);
                    } else {
                        container.append(html);
                    }
                });
                lastMessageId = response.last_id;
                $('.messages').scrollTop($('.messages')[0].scrollHeight);
                markAsRead();
            }
        }
    });
}

function sendMessage() {
    let message = $('#messageInput').val().trim();
    if(!message) return;
    
    $('#sendBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
    
    $.ajax({
        url: 'send_message.php',
        method: 'POST',
        data: { to_user: chatWith, message: message },
        success: function(response) {
            if(response === 'success') {
                $('#messageInput').val('');
                lastMessageId = 0;
                $('#messages').html('💬 No messages yet');
                loadMessages();
            } else {
                showToast('Failed: ' + response);
            }
        },
        complete: function() {
            $('#sendBtn').prop('disabled', false).html('<i class="fas fa-paper-plane"></i> Send');
        }
    });
}

function markAsRead() {
    $.ajax({
        url: 'mark_read.php',
        method: 'POST',
        data: { from_user: chatWith }
    });
}

function showToast(msg) {
    $('.toast').remove();
    $('body').append(`<div class="toast">${msg}</div>`);
    setTimeout(() => $('.toast').remove(), 2000);
}

$('#sendBtn').click(sendMessage);
$('#messageInput').keypress(function(e) {
    if(e.key === 'Enter') sendMessage();
});

setInterval(loadMessages, 2000);
loadMessages();
</script>
<?php endif; ?>
</body>
</html>