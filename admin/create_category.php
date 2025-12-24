<?php
    require_once "../util/header.php";
    require_once "../util/auth_only.php";
    require_once "../util/sql_requests.php";
    if (!is_admin($_SESSION['user_id'])) {
        header("Location: /index.php");
    }
    if (!isset($_POST['new-category-name']) || empty($_POST['new-category-name'])) {
        header("Location: /admin/admin.php");
        exit();
    }
    $category_name = $_POST['new-category-name'];
    $result = add_category($category_name, $_SESSION['user_id']);
    if ($result === -1) {
        echo "<script>alert('Erreur lors de la création de la catégorie.');</script>";
        header("Location: /admin/admin.php");
        exit();
    } else {
        header("Location: /admin/admin.php");
        exit();
    }
    ?>