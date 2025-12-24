<?php 
    require_once "util/header.php";
    require_once "util/sql_requests.php";
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'];
        $password = $_POST['password'];         
        $userID = login($email, $password);
        if ($userID > 0) {
            $_SESSION['user_id'] = $userID;
            header('Location: /home.php');
            exit();
        } elseif ($userID == -1) {
            $messageErreur = 'Mot de passe incorrect.';
        } elseif ($userID == -2) {

            // Créer un utilisateur à la volée
            // Lui attribuer un Pseudo aléatoire unique
            do {
                $pseudo = 'user' . bin2hex(random_bytes(8));
            } while (!isPseudoUnique($pseudo));
            $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
            $userID = register($pseudo, $email, $password);
            $_SESSION['user_id'] = $userID;
            header('Location: /home.php');
            exit();
        } else {
            $messageErreur = 'Erreur de connexion à la base de données.';
        }
    }
?>






<form id="formconnexion" action="index.php" method="post">
    <h2>Se connecter ou créer un compte</h2>
    <label for="username">email :</label>
    <input type="mail" id="email" name="email" required>
    <br>
    <label for="password">Mot de passe:</label>
    <input type="password" id="password" name="password" required>
    <br>
    <input type="submit" value="Se connecter ou créer un compte">
    <div id="erreur"><?php if (!empty($messageErreur)) echo "<p>$messageErreur</p>"; ?></div> 
</form>

<?php 
    require_once "util/footer.php";
?>