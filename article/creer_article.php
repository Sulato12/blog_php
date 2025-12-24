<?php
    require_once "../util/header.php";
    require_once "../util/auth_only.php";
    require_once "../util/sql_requests.php";
    require_once "../util/nav.php";
    ?>
<?php
    if($_SERVER['REQUEST_METHOD']=== 'POST'){
        $titre= $_POST['titre'];
        $cont= $_POST['cont'];
        $idAu= $_SESSION['user_id'];
        $categories = $_POST['categories'];
        if (empty($categories)) {
            $messageErreur="Veuillez sélectionner au moins une catégorie.";

            header('Location: /article/creer_article.php?error=' . urlencode($messageErreur));
            exit();
        }
        $id_art=nouv_art($titre,$cont,$idAu);
        if($id_art<0){
            $messageErreur="erreur de connexion a la base de donnees";
        } else {
            foreach($categories as $categorieID) {
                reliage($categorieID, $id_art);
            }
        }
        // Rediriger vers la page de création après la création de l'article
        header('Location: /article/creer_article.php?error=' . urlencode($messageErreur));
        exit();
    }
?>
<?php
    if (!empty($_GET['error'])) {
        echo "<p class='error_message'>" . htmlspecialchars($_GET['error']) . "</p>";
    }
?>
<form id="newArticle" method="post" action="/article/creer_article.php">
    <br/>
	<label>
		Titre :
		<input type="text" name="titre" required/>
	</label>
	<br/>

    <br/>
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
	<br/>

    <br/>
	<label>
		Description :
		<textarea name="cont" rows="12" cols="50"></textarea>
	</label>
	<br/>

    <button type="submit" onclick="return validateForm();">Créer l'article</button>
</form>
<script>
    function validateForm() {
        const selectElement = document.querySelector('select[name="categories[]"]');
        const selectedOptions = Array.from(selectElement.selectedOptions);
        if (selectedOptions.length === 0) {
            alert("Veuillez sélectionner au moins une catégorie.");
            return false; // Empêche la soumission du formulaire
        }
        return true; // Permet la soumission du formulaire
    }
</script>
<?php 
    require_once "../util/footer.php";
?>

<style>
  .nav_link:nth-child(2) {
    background-color: #f3f7fc;
    border-color : #f3f7fc;
    color: #122c34;
  }
</style>