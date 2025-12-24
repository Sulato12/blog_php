<?php
    require_once "../util/header.php";
    require_once "../util/auth_only.php";
    require_once "../util/sql_requests.php";
    if (!is_admin($_SESSION['user_id'])) {
        if (isset($_POST['action']) && $_POST['action'] === 'edit-password') {

            // Mise à jour du mot de passe pour l'utilisateur courant
            $user_id = $_SESSION['user_id'];
            if (!isset($_POST['password-new']) || !isset($_POST['password-new-confirm'])) {
                $_SESSION['messageErreur'] = 'Données manquantes pour la mise à jour du mot de passe.';
                header("Location: /user/profile.php");
                exit();
            }
            $password_new = $_POST['password-new'];
            $password_new_confirm = $_POST['password-new-confirm'];
            if ($password_new !== $password_new_confirm) {
                $_SESSION['messageErreur'] = 'Les mots de passe ne correspondent pas.';
                header("Location: /user/profile.php");
                exit();
            }
            if (strlen($password_new) < 6) {
                $_SESSION['messageErreur'] = 'Le mot de passe doit contenir au moins 6 caractères.';
                header("Location: /user/profile.php");
                exit();
            }
            $hashed_password = password_hash($password_new, PASSWORD_BCRYPT);
            $result = update_password($user_id, $hashed_password);
            if ($result === -1) {
                $_SESSION['messageErreur'] = 'Erreur lors de la mise à jour du mot de passe.';
            }
            header("Location: /user/profile.php");
            exit();
        }

        $user_id = $_SESSION['user_id'];
        if (!isset($_POST['email']) || !isset($_POST['pseudo'])) {
            $_SESSION['messageErreur'] = 'Données manquantes pour la mise à jour du profil.';
            header("Location: /user/profile.php");
            exit();
        }
        $email = $_POST['email'];
        $pseudo = $_POST['pseudo'];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['messageErreur'] = 'Adresse email invalide.';
            header("Location: /user/profile.php");
            exit();
        }
        if (empty($pseudo)) {
            $_SESSION['messageErreur'] = 'Le pseudo ne peut pas être vide.';
            header("Location: /user/profile.php");
            exit();
        }
        // Vérifier l'unicité du pseudo et de l'email
        $existingUserByPseudo = getUserByPseudo($pseudo);
        if ($existingUserByPseudo && $existingUserByPseudo['id'] != $user_id) {
            $_SESSION['messageErreur'] = 'Le pseudo est déjà utilisé par un autre utilisateur.';
            header("Location: /user/profile.php");
            exit();
        }
        $existingUserByEmail = getUserByEmail($email);
        if ($existingUserByEmail && $existingUserByEmail['id'] != $user_id) {
            $_SESSION['messageErreur'] = 'L\'email est déjà utilisé par un autre utilisateur.';
            header("Location: /user/profile.php");
            exit();
        }
        $result = updateUser($user_id, $email, $pseudo, 0);
        if ($result === -1) {
            $_SESSION['messageErreur'] = 'Erreur lors de la mise à jour du profil.';
        }
        header("Location: /user/profile.php");
        exit();
    }
    if (!isset($_POST['user-details-id'])) {
        header("Location: /admin/admin.php");
        exit();
    }
    $user_id = $_POST['user-details-id'];
    $email = $_POST['user-details-email'];
    $pseudo = $_POST['user-details-pseudo'];
    $admin = $_POST['user-details-admin'];
    $result = updateUser($user_id, $email, $pseudo, $admin);
    if ($result === -1) {
        $_SESSION['messageErreur'] = 'Erreur lors de la mise à jour du profil.';
        header("Location: /admin/admin.php");
        exit();
    } else {
        header("Location: /admin/admin.php");
        exit();
    }

?>