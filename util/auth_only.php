<?php
    if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] <= 0) {
        session_destroy();
        session_start();
        header('Location: /index.php');

        exit();
    }
?>