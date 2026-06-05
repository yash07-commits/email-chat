<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'not_logged_in']);
    exit;
}

if(!isset($_POST['chat_with'])) {
    echo json_encode(['success' => false, 'error' => 'no_chat_user']);
    exit;
}

$current_user = $_SESSION['username'];
$chat_with = mysqli_real_escape_string($conn, $_POST['chat_with']);
$last_id = isset($_POST['last_id']) ? (int)$_POST['last_id'] : 0;

$query = "SELECT id, from_user, to_user, message, 
          DATE_FORMAT(created_at, '%h:%i %p') as time 
          FROM messages 
          WHERE ((from_user = '$current_user' AND to_user = '$chat_with')
          OR (from_user = '$chat_with' AND to_user = '$current_user'))
          AND id > $last_id
          ORDER BY created_at ASC";

$result = mysqli_query($conn, $query);

$messages = [];
$last_id = 0;

while($row = mysqli_fetch_assoc($result)) {
    $messages[] = [
        'id' => $row['id'],
        'from_user' => $row['from_user'],
        'to_user' => $row['to_user'],
        'message' => nl2br(htmlspecialchars($row['message'])),
        'time' => $row['time']
    ];
    $last_id = $row['id'];
}

echo json_encode([
    'success' => true,
    'messages' => $messages,
    'last_id' => $last_id
]);
?>