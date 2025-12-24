<?php
    require_once "../util/header.php";
    require_once "../util/auth_only.php";
    require_once "../util/nav.php";
    require_once "../util/sql_requests.php";
    if (!is_admin($_SESSION['user_id'])) {
        header("Location: /index.php");
    }
?>

<?php
    if(!empty($_POST['action']) && !empty($_POST['content_type'] && !empty($_POST['content_id']) && isset($_GET['user_id']))) {
        $action = $_POST['action'];
        $type = $_POST['content_type'];
        $content_id = $_POST['content_id'];
        if ($action === 'delete') {
            if ($type === 'article') {
                delete_article($content_id, $_SESSION['user_id']);
            } else if ($type === 'comment') {
                delete_comment($content_id, $_SESSION['user_id']);
            }
            // Rediriger sur la page précédente pour éviter la suppression multiple lors du rafraîchissement
            // Si la page précédente n'est pas disponible, rediriger vers admin-contenu.php
            header('Location: /admin/admin-contenu.php?user_id='.$_GET['user_id']);
            exit();
        } else {
            echo "Unknown action: " . $action;
            header('Location: /admin/admin-contenu.php?user_id='.$_GET['user_id']);
        }
        header('Location: /admin/admin-contenu.php?user_id='.$_GET['user_id']);
        exit();
    } 

    if (isset($_GET['user_id'])) {
        $user_id = $_GET['user_id'];
        $articles = get_user_articles_by_id($user_id);
        $comments = get_comments_by_user_id($user_id);
        $user = getUserById($user_id);
    } else {
        header('Location: /admin/dmin.php');
        exit();
    }
?>
<div class = 'pseudoteur'>
<h1>Contenu posté par l'utilisateur <?php echo htmlspecialchars($user['pseudo']); ?></h1></div>
<?php
    echo "<div id='container_mes_articles'><div class='mes_articles'><h1>Articles :</h1>";
    if ($articles) {
        foreach ($articles as $article) {
            echo "<div class='mon_article'><a class='mon_article' title='Voir l&apos;article' href='/article/articles.php?id=" . $article['id'] . "'>" . htmlspecialchars($article['titre']) . "</a>";
            echo "<a class='delete_article' title='Supprimer' href='/user/mes_articles.php?delete_article=".$article['id']."'><img src='/images/corbeille.png' alt='supprimer'></a></div>";
        }
    } else {
        echo "<p>Aucun article trouvé.</p>";
    }

    // Afficher les commentaires de l'utilisateur
    echo "</div><div class='mes_commentaires'><h1>Commentaires :</h1>";
    if ($comments) {
        foreach ($comments as $comment) {
            $article = get_article_by_id($comment['article']);
            echo "<div class='mon_commentaire'><p class='article_comment'>Sur l'article <a class='article' href='/article/articles.php?id=" . htmlspecialchars($comment['article']) . "'>" . htmlspecialchars($article['titre']) . "</a> :</p>";
            echo "<a class='comment_content' href='/article/articles.php?id=" . htmlspecialchars($comment['article']) . "#". $comment['id']."'>" . nl2br(htmlspecialchars($comment['description'])) . "</a>";
            echo "<a class='delete_comment' href='/article/mes_articles.php?delete_comment=".$comment['id']."'><img src='/images/corbeille.png' alt='supprimer'></a></div>";

        }
    } else {
        echo "<p>Aucun commentaire trouvé.</p>";
    }
    echo "</div></div>";
    ?>
</div>
<?php
    require_once "../util/footer.php";
?>