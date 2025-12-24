<?php
    require_once '../util/header.php';
    require_once '../util/nav.php';
    require_once '../util/auth_only.php'; // Redirige les utilisateurs non authentifiés vers index.php
    require_once '../util/sql_requests.php';

?>
<?php
    echo"<div class='article'>" ;
    if (!isset($_GET['id'])) {
        header('Location: /home.php');
        exit();
    } else {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['comment'])) {
            $article_id = $_GET['id'];
            $user_id = $_SESSION['user_id'];
            $comment_content = $_POST['comment'];
            $result = add_comment($article_id, $user_id, $comment_content);
            if ($result === -1) {
                echo "<script>alert('Erreur lors de l\'ajout du commentaire.');</script>";
            }
            $page_referer = $_SERVER['HTTP_REFERER'] ?? '/home.php';
            header('Location: ' . $page_referer);
            exit();
        }
        $article_id = $_GET['id'];
        $article = get_article_by_id($article_id);
        $categories = get_categories_by_article_id($article_id);
        if (!$article) {
            echo "<h1>Article non trouvé</h1>";
            exit();
        } else {
            echo"<div class='contenu'>" ;
            echo "<h1>" . htmlspecialchars($article['titre']) . "</h1>";
            echo "<p>" . nl2br(htmlspecialchars($article['description'])) . "</p>";
            echo"<div class='categories'>" ;
            foreach ($categories as $category) {
                echo"<div class='category'>" ;
                echo "<p class='cat-article'>".$category['nom']."</p>";
                echo"</div>";
            }
            echo"</div>";
            echo"</div>";
            echo"<div class='commentaires'>" ;
            $comments = get_comments_by_article_id($article_id);
            echo "<form action='articles.php?id=" . htmlspecialchars($article_id) . "' method='post'>
                    <input type='text' name='comment' required placeholder='Ajouter un commentaire...'>
                    <input type='submit' value='Envoyer'>
                </form>";
            echo "<h2>Commentaires :</h2>";
            $admin = is_admin($_SESSION['user_id']);
            if ($comments) {
                echo"<div class='les_commentaires'>" ;
                foreach ($comments as $comment) {
                    echo "<div id='".$comment['comment_id']."'><p><strong>" . htmlspecialchars($comment['pseudo']) . " :</strong> " . nl2br(htmlspecialchars($comment['description'])) . "</p>";
                    if ($admin) {
                    echo "<a class='delete_com' href='/user/mes_articles.php?delete_comment=".$comment['comment_id']."'><img src='/images/corbeille.png' alt='supprimer'></a>";
                    }
                    echo "</div>";
                }   
                echo"</div>" ;
            } else {
                echo"<div class='les_commentaires'>" ;
                echo "<p>Aucun commentaire pour cet article.</p>";
                echo"</div>" ;
            }
            echo"</div>";
        }

    }
    echo"</div>" ;
?>
</div>

<?php
    require_once '../util/footer.php';
?>