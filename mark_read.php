<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

if(!isset($_SESSION['user_id'])) {
    echo 'error';
    exit;
}

if(isset($_POST['from_user'])) {
    $current_user = $_SESSION['username'];
    $from_user = mysqli_real_escape_string($conn, $_POST['from_user']);
    
    mysqli_query($conn, "UPDATE messages SET is_read = 1 
                         WHERE from_user = '$from_user' AND to_user = '$current_user'");
    echo 'success';
} else {
    echo 'error';
}
?>