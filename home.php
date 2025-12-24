<?php 
    require_once 'util/header.php';
    require_once 'util/nav.php';
    require_once 'util/auth_only.php'; // Redirige les utilisateurs non authentifiés vers index.php
    require_once 'util/sql_requests.php';
?>

<form action="/home.php" method="get">
    <input type="text" id="pseudo" name="pseudo" placeholder="Rechercher un article par pseudo...">
    <button type="button" id="filter_toggle" onclick="document.querySelector('.category_filters').style.display = document.querySelector('.category_filters').style.display === 'none' ? 'block' : 'none';">
        Filtres par catégorie
    </button>
    <div class="category_filters" style="display:none;">
        <?php foreach (get_all_categories() as $category): ?>
            <label>
                <input type="checkbox" name="category[]" value="<?php echo htmlspecialchars($category['id']); ?>" <?php echo (isset($_GET['category']) && in_array($category['id'], $_GET['category'])) ? 'checked' : ''; ?>>
                <?php echo htmlspecialchars($category['nom']); ?>
            </label>
        <?php endforeach; ?>
    </div>
    <input type="submit" value="Rechercher">    
</form>
<?php
    $articlesPerPage = 5.0;
    $cptArt = get_count_articles();
    $admin = is_admin($_SESSION['user_id']);
    if (!empty($_GET['page'])) {
        $page = (int)$_GET['page'];
    } else {
        $page = 1;
    }
    if (!empty($_GET['pseudo'])) {
        $pseudo = $_GET['pseudo'];
        $articles = get_user_articles($pseudo);
    } else  {
        $articles = get_all_articles();
    }

    // Filtrer par catégories si des catégories sont sélectionnées
    if (!empty($_GET['category']) && is_array($_GET['category'])) {
        $filteredArticles = [];
        foreach ($articles as $article) {
            $articleCategories = get_categories_by_article_id($article['id']);
            $articleCategoryIds = array_column($articleCategories, 'id');
            foreach ($_GET['category'] as $selectedCategoryId) {
                if (in_array($selectedCategoryId, $articleCategoryIds)) {
                    $filteredArticles[] = $article;
                    break;
                }
            }
        }
        $articles = $filteredArticles;
    }

    $first = ($page - 1) * $articlesPerPage;
    $cptArt = count($articles);
    $first = ($page - 1) * $articlesPerPage;
    $articles = array_slice($articles, $first, $articlesPerPage);
    
    $categories = [];
    if ($articles) {
        echo "<div class='les_articles'>";
        foreach ($articles as $article) {
            $categories = get_categories_by_article_id($article['id']);
            echo "<div class='articleSolo'>";
            echo "<h3><a href='/article/articles.php?id=" . htmlspecialchars($article['id']) . "'>" . "Titre : " . htmlspecialchars($article['titre']) . "<br>"."   Auteur : ". htmlspecialchars($article['pseudo'])."</a></h3>";
            echo "<div class='ctg'>";
            foreach ($categories as $category) {
                echo "<span class='category_tag'>" . htmlspecialchars($category['nom']) . "</span> ";
            }
            echo "</div>";
            echo "</a>";
            if ($admin) {
                echo "<div class='supprimer'>";
                echo"<a href='/user/mes_articles.php?delete_article=".$article['id']."'>supprimer</a>";
                echo "</div>";
            }
            echo "</div>";
        }
        echo "</div>";
        echo "<div class='bpage'>";
        if ($page >= 2) {
            echo "<div class='prec'>";
            echo '<a href="/home.php?page='.(string) ((int) $page - 1).'&pseudo='.$pseudo.'">< page précédente </a>';
            echo "</div>";
        }
        if ($page <$cptArt/$articlesPerPage) {
            echo "<div class='suiv'>";
            echo '<a href="/home.php?page='.(string) ((int) $page + 1).'&pseudo='.$pseudo.'">page suivante ></a>';
            echo "</div>";
        }
        echo "</div>";
    } else {
        echo "<p>Aucun article trouvé.</p>";
    }
    require_once 'util/footer.php';
?>

<style>
    .nav_link:nth-child(1) {
        background-color: #f3f7fc;
        border-color : #f3f7fc;
        color: #122c34;
    }
</style>