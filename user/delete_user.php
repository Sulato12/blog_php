<?php
    require_once "../util/header.php";
    require_once "../util/auth_only.php";
    require_once "../util/sql_requests.php";
    if (!is_admin($_SESSION['user_id'])) {
        $result = deleteUser($_SESSION['user_id']);
        header("Location: /index.php");
        exit();
    }
    if (!isset($_POST['user-details-id'])) {
        header("Location: /admin/admin.php");
        exit();
    }
    $user_id = $_POST['user-details-id'];
    $result = deleteUser($user_id);
    if ($result === -1) {
        echo "<script>alert('Erreur lors de la suppression de l\'utilisateur.');</script>";
        header("Location: /admin/admin.php");
        exit();
    } else {
        header("Location: /admin/admin.php");
        exit();
    }

?>