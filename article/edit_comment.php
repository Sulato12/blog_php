<?php
    require_once "../util/header.php";
    require_once "../util/auth_only.php";
    require_once "../util/sql_requests.php";
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['comment_id']) && !empty($_POST['content'])) {
        $comment_id = $_POST['comment_id'];
        $new_title = $_POST['title'];
        $new_content = $_POST['content'];
        $result = edit_comment($comment_id, $_SESSION['user_id'], $new_content);
        if ($result) {
            echo "Commentaire mis à jour avec succès.";
        } else {
            echo "Erreur lors de la mise à jour du commentaire.";
        }
        // Rediriger pour éviter la resoumission du formulaire
    }
    header('Location: /user/mes_articles.php');
    exit();
?>