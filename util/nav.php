<div class="Navigation">
    <a class="nav_link" href="/home.php">Accueil</a>
    <a class="nav_link" href="/article/creer_article.php">Ajouter un article</a>
    <a class="nav_link" href="/user/mes_articles.php">Voir vos articles</a>
    <a class="nav_link" href="/user/profile.php">Profil</a>
    <?php
        require_once __DIR__."/sql_requests.php";
        if (isset($_SESSION['user_id']) && is_admin($_SESSION['user_id'])) {
            echo '<a class="nav_link" href="/admin/admin.php">Administration</a>';
        }
    ?>
    <a class="nav_link" href="/user/logout.php">Déconnexion</a>
</div>