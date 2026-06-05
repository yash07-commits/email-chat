<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

if(!isset($_SESSION['user_id'])) {
    echo 'not_logged_in';
    exit;
}

if(isset($_POST['to_user']) && isset($_POST['message'])) {
    $from_user = mysqli_real_escape_string($conn, $_SESSION['username']);
    $to_user = mysqli_real_escape_string($conn, $_POST['to_user']);
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));
    
    if(empty($message)) {
        echo 'empty';
        exit;
    }
    
    $query = "INSERT INTO messages (from_user, to_user, message, created_at) 
              VALUES ('$from_user', '$to_user', '$message', NOW())";
    
    if(mysqli_query($conn, $query)) {
        echo 'success';
    } else {
        echo 'db_error';
    }
} else {
    echo 'invalid';
}
?>