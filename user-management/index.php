<?php
//version 4.0 
session_start();
// Redirect based on session
if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
} else {
    header('Location: login.php');
}
exit;
