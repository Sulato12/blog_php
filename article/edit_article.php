<?php
    require_once "../util/header.php";
    require_once "../util/auth_only.php";
    require_once "../util/sql_requests.php";
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['article_id']) && !empty($_POST['title']) && !empty($_POST['content']) && !empty($_POST['categories'])) {
        $article_id = $_POST['article_id'];
        $new_title = $_POST['title'];
        $new_content = $_POST['content'];
        $result = edit_article($article_id, $_SESSION['user_id'], $new_content, $new_title);
        clearCategoryAssociationsForArticle($article_id);
        foreach($_POST['categories'] as $categorieID) {
            reliage($categorieID, $article_id);
        }
        if (!$result) {
            $_SESSION['messageErreur'] = "Erreur lors de la mise à jour de l'article.";
        }
        // Rediriger pour éviter la resoumission du formulaire
    }
    header('Location: /user/mes_articles.php');
    exit();
?>