<?php
    require_once "../util/header.php";
    require_once "../util/sql_requests.php";
    require_once "../util/nav.php";
    require_once "../util/auth_only.php"; // Redirige les utilisateurs non authentifiés vers index.php
    $userID = $_SESSION['user_id'];
    $user = getUserById($userID); 
    if (isset($_SESSION['messageErreur'])) {
        $messageErreur = $_SESSION['messageErreur'];
        unset($_SESSION['messageErreur']);
    }
?>
    <form id="formprofil" method="post" action="">
        <label for="pseudo">Pseudo :</label>
        <input type="text" id="pseudo" name="pseudo" required value="<?php echo isset($user['pseudo']) ? htmlspecialchars($user['pseudo']) : ''; ?>">
        <br>
        <label for="email">Email :</label>
        <input type="email" id="email" name="email" required value="<?php echo isset($user['email']) ? htmlspecialchars($user['email']) : ''; ?>">
        <br>
        <div class="bprofil">
            <button type="button" onclick="openEditPasswordModal()">Changer le mot de passe</button>
            <button type="submit" formaction="/user/update_user.php">Mettre à jour le profil</button>
            <button type="submit" formaction="/user/delete_user.php" onclick="return confirm('Voulez vous vraiment supprimer votre compte ?');">Supprimer le compte</button>
        </div>
        <div id="erreur"><?php if (!empty($messageErreur)) echo "<p>$messageErreur</p>"; ?></div>
    </form>
<?php 
    require_once "../util/footer.php";
?>  

<style>
    .nav_link:nth-child(4) {
        background-color: #f3f7fc;
        border-color : #f3f7fc;
        color: #122c34;
    }
</style>
<div id="edit-password-modal" class="modal" style="display:none;">
    <div class="modal-content">
        <span class="close" onclick="closeEditModal(this)">&times;</span>
        <h2>Changer son mot de passe</h2>
        <form id="edit_article_form" method="POST" action="/user/update_user.php">
            <input type="hidden" name="action" value="">
            <label for="password-new">Nouveau mot de passe :</label><br>
            <input type="password" id="password-new" name="password-new" required><br><br>
            <label for="password-new-confirm">Confirmer le mot de passe :</label><br>
            <input type="password" id="password-new-confirm" name="password-new-confirm" required><br><br>
            <div id="password-error" style="color:red;"></div>
            <button type="submit" disabled>Changer le mot de passe</button>
        </form>
    </div>
</div>

<script>
    function openEditPasswordModal() {
        const modal = document.getElementById("edit-password-modal");
        modal.style.display = "block";
        const actionInput = document.querySelector("#edit_article_form input[name='action']");
        actionInput.value = 'edit-password';
    }

    function closeEditModal(button) {
        const modal = button.parentElement.parentElement;
        modal.style.display = "none";
        const actionInput = document.querySelector("#edit_article_form input[name='action']");
        actionInput.value = '';
    }

    const passwordNewInput = document.getElementById("password-new");
    const passwordNewConfirmInput = document.getElementById("password-new-confirm");
    const passwordErrorDiv = document.getElementById("password-error");
    const submitButton = document.querySelector("#edit-password-modal button[type='submit']");

    function validatePasswords() {
        const passwordNew = passwordNewInput.value;
        const passwordNewConfirm = passwordNewConfirmInput.value;

        if (passwordNew !== passwordNewConfirm) {
            passwordErrorDiv.textContent = "Les mots de passe ne correspondent pas.";
            submitButton.disabled = true;
        } else {
            passwordErrorDiv.textContent = "";
            submitButton.disabled = false;
        }
    }

    passwordNewInput.addEventListener("input", validatePasswords);
    passwordNewConfirmInput.addEventListener("input", validatePasswords);
</script>