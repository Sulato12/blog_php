<?php
    require_once "../util/header.php";
    require_once "../util/auth_only.php";
    require_once "../util/nav.php";
    require_once "../util/sql_requests.php";
?>

<?php
    if (isset($_SESSION['messageErreur'])) {
        $messageErreur = $_SESSION['messageErreur'];
        echo "<script>alert('$messageErreur');</script>";
        unset($_SESSION['messageErreur']);
    }

    if(!empty($_GET['delete_article'])){
        delete_article($_GET['delete_article'],$_SESSION['user_id']);
        // Rediriger sur la page précédente pour éviter la suppression multiple lors du rafraîchissement
        // Si la page précédente n'est pas disponible, rediriger vers mes_articles.php
        $page_referer = $_SERVER['HTTP_REFERER'] ?? '/user/mes_articles.php';
        header('Location: ' . $page_referer);
        exit();
    } else if(!empty($_GET['delete_comment'])){
        delete_comment($_GET['delete_comment'],$_SESSION['user_id']);
        // Rediriger sur la page précédente pour éviter la suppression multiple lors du rafraîchissement
        // Si la page précédente n'est pas disponible, rediriger vers mes_articles.php
        $page_referer = $_SERVER['HTTP_REFERER'] ?? '/user/mes_articles.php';
        header('Location: ' . $page_referer);
        exit();
    }

    // Afficher les articles de l'utilisateur
    $articles= get_user_articles_by_id($_SESSION['user_id']);
    echo "<div id='container_mes_articles'><div class='mes_articles'><h1>Mes articles :</h1>";
    if ($articles) {
        foreach ($articles as $article) {
            echo "<div class='mon_article' id='my_article_".$article['id']."'>";
            echo "<a class='mon_article' title='Voir l&apos;article' href='/article/articles.php?id=" . $article['id'] . "'>" . htmlspecialchars($article['titre']) . "</a>";
            echo "<img class='edit_article' title='Éditer' src='/images/pen.png' alt='éditer' onclick='editArticle(" . $article['id'] . ")'/>";
            echo "<a class='delete_article' title='Supprimer' href='/user/mes_articles.php?delete_article=".$article['id']."'><img src='/images/corbeille.png' alt='supprimer'></a></div>";
        }
    } else {
        echo "<p>Aucun article trouvé.</p>";
    }

    // Afficher les commentaires de l'utilisateur
    echo "</div><div class='mes_commentaires'><h1>Mes commentaires :</h1>";
    $comments = get_comments_by_user_id($_SESSION['user_id']);
    if ($comments) {
        foreach ($comments as $comment) {
            $article = get_article_by_id($comment['article']);
            echo "<div class='mon_commentaire'><p class='article_comment'>Sur l'article <a class='article' href='/article/articles.php?id=" . htmlspecialchars($comment['article']) . "'>" . htmlspecialchars($article['titre']) . "</a> :</p>";
            echo "<a class='comment_content' href='/article/articles.php?id=" . htmlspecialchars($comment['article']) . "#". $comment['id']."'>" . nl2br(htmlspecialchars($comment['description'])) . "</a>";
            echo "<img class='edit_comment' title='Éditer' src='/images/pen.png' alt='éditer' onclick='editComment(" . $comment['id'] . ")'/>";
            echo "<a class='delete_comment' href='/user/mes_articles.php?delete_comment=".$comment['id']."'><img src='/images/corbeille.png' alt='supprimer'></a></div>";

        }
    } else {
        echo "<p>Aucun commentaire trouvé.</p>";
    }
    echo "</div></div>";

?>

<?php 
    require_once "../util/footer.php";
?>

<div id="edit_article_modal" class="modal" style="display:none;">
    <div class="modal-content">
        <span class="close" onclick="closeEditModal(this)">&times;</span>
        <h2>Éditer l'article</h2>
        <form id="edit_article_form" method="POST" action="/article/edit_article.php">
            <label>
                Categorie :
                <select name="categories[]" multiple size="5">
                    <?php
                        $categories=get_all_categories();
                        foreach($categories as $categorie){
                            echo "<option value='".$categorie['id']."'>".$categorie['nom']."</option>";
                        }    
                    ?>
                </select>
            </label>
            <input type="hidden" name="article_id" id="edit_article_id">
            <label for="edit_article_title">Titre :</label><br>
            <input type="text" id="edit_article_title" name="title" required><br><br>
            <label for="edit_article_content">Contenu :</label><br>
            <textarea id="edit_article_content" name="content" rows="10" cols="50" required></textarea><br><br>
            <input type="submit" value="Enregistrer les modifications">
        </form>
    </div>
</div>
<div id=edit_comment_modal class="modal" style="display:none;">
    <div class="modal-content">
        <span class="close" onclick="closeEditModal(this)">&times;</span>
        <h2>Éditer le commentaire</h2>
        <form id="edit_comment_form" method="POST" action="/article/edit_comment.php">
            <input type="hidden" name="comment_id" id="edit_comment_id">
            <label for="edit_comment_content">Contenu :</label><br>
            <textarea id="edit_comment_content" name="content" rows="10" cols="50" required></textarea><br><br>
            <input type="submit" value="Enregistrer les modifications">
        </form>
    </div>
</div>
<script>
    <?php echo "const article_contents = " . json_encode($articles) . ";"; ?>
    <?php echo "const comment_contents = " . json_encode($comments) . ";"; ?>
    <?php echo "const cat_associations = " . json_encode(getAssocCategoriesForAllArticles()) . ";"; ?>    
    function editArticle(articleId) {
        const modal = document.getElementById("edit_article_modal");
        const article = article_contents.find(a => a.id == articleId);
        if (article) {
            document.getElementById("edit_article_id").value = article.id;
            document.getElementById("edit_article_title").value = article.titre;
            document.getElementById("edit_article_content").value = article.description;
            const selectElement = modal.querySelector('select[name="categories[]"]');
            for (let i = 0; i < selectElement.options.length; i++) {
                
                const option = selectElement.options[i];
                option.selected = false; // Réinitialiser la sélection
                const optionValue = parseInt(option.value);
                for (const assoc of cat_associations) {
                    if (assoc.id_article === article.id && assoc.id_categorie === optionValue) {
                        option.selected = true;
                    }
                }
            modal.style.display = "block";
            }
        }
    }
    
    function editComment(commentId) {
        const modal = document.getElementById("edit_comment_modal");
        const comment = comment_contents.find(c => c.id == commentId);
        if (comment) {
            document.getElementById("edit_comment_id").value = comment.id;
            document.getElementById("edit_comment_content").value = comment.description;
            modal.style.display = "block";
        }
    }



    function closeEditModal(button) {
        const modal = button.parentElement.parentElement;
        modal.style.display = "none";
    }
</script>
<style>
  .nav_link:nth-child(3) {
    background-color: #f3f7fc;
    border-color : #f3f7fc;
    color: #122c34;
  }
</style> 