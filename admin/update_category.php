<?php
    require_once "../util/header.php";
    require_once "../util/auth_only.php";
    require_once "../util/sql_requests.php";
    if (!is_admin($_SESSION['user_id'])) {
        header("Location: /index.php");
        exit();
    }
    if (!isset($_POST['category-details-id'])) {
        header("Location: /admin/admin.php");
        exit();
    }
    $category_id = $_POST['category-details-id'];
    $category_name = $_POST['category-details-name'];
    $result = update_category($category_id, $category_name, $_SESSION['user_id']);
    if ($result === -1) {
        echo "<script>alert('Erreur lors de l\'édition de la catégorie.');</script>";
        header("Location: /admin/admin.php");
        exit();
    } else {
        header("Location: /admin/admin.php");
        exit();
    }