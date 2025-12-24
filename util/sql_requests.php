<?php
    function login($email, $password) {
        try {
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('SELECT * FROM user WHERE email = ?');
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($user) {
                if (password_verify($password, $user['password'])) {
                    return $user['id'];
                } else {
                    return -1; // Mot de passe incorrect
                }
            } else {
                return -2; // Utilisateur non trouvé
            }
        } catch (PDOException $e) {
            echo "<script>alert('Erreur de connexion à la base de données : " . $e->getMessage() . "');</script>";
            return -3; // Erreur de connexion
        }
    }

    function register($pseudo, $email, $password) {
        try {
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('INSERT INTO user (pseudo, email, password) VALUES (?, ?, ?)');
            $stmt->execute([$pseudo, $email, $password]);
            return $pdo->lastInsertId();
        } catch (PDOException $e) {
            if($e->getCode() == 23000){
                return -1; // Pseudo ou email déjà utilisé
            }
            else{
                return -2; // Erreur lors de l'inscription
            }
        }
    }

    function nouv_art($titre, $cont, $idAu){
        try {
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('INSERT INTO article (titre, description, user) VALUES (?, ?, ?)');
            $stmt->execute([$titre, $cont, $idAu]);
            return $pdo->lastInsertId();
        } catch (PDOException $e) {
            return -1;
        }
    }

    function get_articles($first, $count){
        try {
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('SELECT article.*, user.id as user_id, user.pseudo FROM article JOIN user on user.id = article.user ORDER BY id DESC LIMIT ?, ?');
            $stmt->execute([$first, $count]);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

function get_user_articles($user_pseudo){
        try {
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('SELECT article.*, user.id as user_id, user.pseudo FROM article JOIN user ON user.id = article.user WHERE user.pseudo = ? ORDER BY id DESC');
            $stmt->execute([$user_pseudo]);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    function get_user_articles_by_id($user_id){
        try {
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('SELECT * FROM article WHERE user = ? ORDER BY id DESC');
            $stmt->execute([$user_id]);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    function get_article_by_id($article_id){
        try {
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('SELECT * FROM article WHERE id = ?');
            $stmt->execute([$article_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }

    function get_comments_by_article_id($article_id){
        try {
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('SELECT commentaire.id as comment_id, commentaire.*, user.* FROM commentaire JOIN user ON user.id = commentaire.user WHERE article = ? ORDER BY id ASC');
            $stmt->execute([$article_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    function add_comment($article_id, $user_id, $comment_content){
        try {
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('INSERT INTO commentaire (description, article, user) VALUES (?, ?, ?)');
            $stmt->execute([$comment_content, $article_id, $user_id]);
            return $pdo->lastInsertId();
        } catch (PDOException $e) {
            return -1;
        }
    }

    function delete_article($article_id, $user_id){
        try{
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            if (is_admin($user_id)) {
                // L'utilisateur est administrateur, il peut supprimer n'importe quel article
                $stmt= $pdo->prepare('DELETE FROM commentaire WHERE article =?');
                $stmt->execute([$article_id]);
                $stmt= $pdo->prepare('DELETE FROM article WHERE id =?');
                $stmt->execute([$article_id]);
                return 1;
            }
            // Si l'utilisateur n'est pas admin, vérifier la propriété de l'article
            $stmt = $pdo->prepare('SELECT id FROM article WHERE id=? AND user=? '); // Vérifie que l'article appartient bien à l'utilisateur
            $stmt->execute([$article_id, $user_id]);
            $article = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$article) {
                return -1;
            }
            $stmt= $pdo->prepare('DELETE FROM commentaire WHERE article =?');
            $stmt->execute([$article_id]);

            $stmt= $pdo->prepare('DELETE FROM article WHERE id =?');
            $stmt->execute([$article_id]);
            return 1;
        } catch (PDOException $e) {
            return -2;
        }
    }

    function get_all_categories(){
        try{
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt= $pdo-> prepare('SELECT * FROM Categories');
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return -1;
        }
    }

    function reliage($idCat, $idArt){
        try{
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt= $pdo-> prepare('INSERT INTO assoc_categories (id_article, id_categorie) VALUES (?,?)');
            $stmt->execute([$idArt, $idCat]);
            return $pdo-> lastInsertId();
        } catch(PDOException $e) {
            return -1;
        }
    }

    function is_admin($user_id){
        try{
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('SELECT admin FROM user WHERE id=?');
            $stmt->execute([$user_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($user && $user['admin'] == 1) {
                return true;
            } else {
                return false;
            }
        } catch (PDOException $e) {
            return false;
        }
    }

    function get_comments_by_user_id($user_id){
        try {
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('SELECT * FROM commentaire WHERE user = ? ORDER BY id DESC');
            $stmt->execute([$user_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    function delete_comment($comment_id, $user_id){
        try{
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            if (is_admin($user_id)) {
                // L'utilisateur est administrateur, il peut supprimer n'importe quel commentaire
                $stmt= $pdo->prepare('DELETE FROM commentaire WHERE id =?');
                $stmt->execute([$comment_id]);
                return 1;
            }
            // Si l'utilisateur n'est pas admin, vérifier la propriété du commentaire
            $stmt = $pdo->prepare('SELECT * FROM commentaire WHERE id=? AND user=? '); // Vérifie que le commentaire appartient bien à l'utilisateur
            $stmt->execute([$comment_id, $user_id]);
            $comment = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$comment) {
                return -1;
            }

            $stmt= $pdo->prepare('DELETE FROM commentaire WHERE id =?');
            $stmt->execute([$comment_id]);
            return 1;
        } catch (PDOException $e) {
            return -2;
        }
    }

    function get_categories_by_article_id($article_id) {
        $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stmt = $pdo->prepare('SELECT categories.* FROM categories JOIN assoc_categories ON categories.id = assoc_categories.id_categorie WHERE assoc_categories.id_article=?');
        $stmt->execute([$article_id]);
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $categories;
    }


    function get_count_articles() {
        try{
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('SELECT count(*) as cpt FROM article');
            $stmt->execute();
            $cpt = $stmt->fetch(PDO::FETCH_ASSOC);
            return $cpt['cpt'];
        } catch (PDOException $e) {
            return 0;
        }
    }

    function getAllUsers() {
        try {
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('SELECT * FROM user');
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
    function updateUser($id, $email, $pseudo, $isAdmin) {
        try {
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('UPDATE user SET email = ?, pseudo = ?, admin = ? WHERE id = ?');
            $stmt->execute([$email, $pseudo, $isAdmin, $id]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    function deleteUser($id) {
        try {
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('DELETE FROM user WHERE id = ?');
            $stmt->execute([$id]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    function get_all_articles() {
        try {
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('SELECT article.*, user.id as user_id, user.pseudo FROM article JOIN user on user.id = article.user ORDER BY id DESC');
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    function edit_article($article_id, $user_id, $content, $title) {
        try {
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $can_edit = is_admin($user_id);
            // Si l'utilisateur n'est pas admin, vérifier la propriété de l'article
            
            if (!$can_edit) {
                $stmt = $pdo->prepare('SELECT id FROM article WHERE id=? AND user=? '); // Vérifie que l'article appartient bien à l'utilisateur
                $stmt->execute([$article_id, $user_id]);
                $article = $stmt->fetch(PDO::FETCH_ASSOC);
                $can_edit = $article != null;
            }
            $stmt = $pdo->prepare('UPDATE article SET description = ? WHERE id = ?');
            $stmt->execute([$content, $article_id]);
            
            $stmt = $pdo->prepare('UPDATE article SET titre = ? WHERE id = ?');
            $stmt->execute([$title, $article_id]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    function edit_comment($comment_id, $user_id, $content) {
        try {
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $can_edit = is_admin($user_id);
            // Si l'utilisateur n'est pas admin, vérifier la propriété du commentaire
            
            if (!$can_edit) {
                $stmt = $pdo->prepare('SELECT id FROM commentaire WHERE id=? AND user=? '); // Vérifie que le commentaire appartient bien à l'utilisateur
                $stmt->execute([$comment_id, $user_id]);
                $comment = $stmt->fetch(PDO::FETCH_ASSOC);
                $can_edit = $comment != null;
            }
            $stmt = $pdo->prepare('UPDATE commentaire SET description = ? WHERE id = ?');
            $stmt->execute([$content, $comment_id]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    function getUserById($user_id) {
        try {
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('SELECT * FROM user WHERE id = ?');
            $stmt->execute([$user_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }

    function getUserByEmail($email) {
        try {
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('SELECT * FROM user WHERE email = ?');
            $stmt->execute([$email]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }

    function getUserByPseudo($pseudo) {
        try {
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('SELECT * FROM user WHERE pseudo = ?');
            $stmt->execute([$pseudo]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }

    function update_password($user_id, $new_hashed_password) {
        try {
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('UPDATE user SET password = ? WHERE id = ?');
            $stmt->execute([$new_hashed_password, $user_id]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    function add_category($category_name, $user_id) {
        try {
            if (!is_admin($user_id)) {
                return -2; // Non autorisé
            }
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('INSERT INTO Categories (nom) VALUES (?)');
            $stmt->execute([$category_name]);
            return $pdo->lastInsertId();
        } catch (PDOException $e) {
            return -1; // Erreur lors de l'ajout
        }
    }

    function update_category($category_id, $new_name, $user_id) {
        try {
            if (!is_admin($user_id)) {
                return -2; // Non autorisé
            }
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('UPDATE Categories SET nom = ? WHERE id = ?');
            $stmt->execute([$new_name, $category_id]);
            return true;
        } catch (PDOException $e) {
            return false; // Erreur lors de la mise à jour
        }
    }

    function delete_category($category_id, $user_id) {
        try {
            if (!is_admin($user_id)) {
                return -2; // Non autorisé
            }
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Supprimer les associations avec les articles
            $stmt = $pdo->prepare('DELETE FROM assoc_categories WHERE id_categorie = ?');
            $stmt->execute([$category_id]);
            // Supprimer la catégorie
            $stmt = $pdo->prepare('DELETE FROM Categories WHERE id = ?');
            $stmt->execute([$category_id]);
            return true;
        } catch (PDOException $e) {
            return false; // Erreur lors de la suppression
        }
    }

    function isPseudoUnique($pseudo) {
        try {
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('SELECT COUNT(*) as count FROM user WHERE pseudo = ?');
            $stmt->execute([$pseudo]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['count'] == 0;
        } catch (PDOException $e) {
            return false; // En cas d'erreur, considérer que le pseudo n'est pas unique
        }
    }
    function getAssocCategoriesForAllArticles() {
        try {
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('SELECT * FROM assoc_categories');
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    function clearCategoryAssociationsForArticle($article_id) {
        try {
            $pdo = new PDO('sqlite:'.__DIR__.'/../data.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('DELETE FROM assoc_categories WHERE id_article = ?');
            $stmt->execute([$article_id]);
            return true;
        } catch (PDOException $e) {
            return false; // Erreur lors de la suppression des associations
        }
    }
?>