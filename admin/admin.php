<?php
    require_once "../util/header.php";
    require_once "../util/auth_only.php";
    require_once "../util/sql_requests.php";
    require_once "../util/nav.php";
    if (!is_admin($_SESSION['user_id'])) {
        header("Location: /index.php");
    }

?>
<div class="admin-page">
    <form id="administration-user" action="" method="post">
        <h1>Administration des utilisateurs</h1>
        <div class="admin-container">
            <div class="utilisateurs">
                
                <p>Sélectionnez un utilisateur pour voir ses informations :</p>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Pseudo</th>
                        <th>Administrateur</th>
                    </tr>
                    <?php
                        $users = getAllUsers();
                        foreach ($users as $user) {;                
                            echo '<tr onclick="onRowClicked(this)">';
                            echo "<td>" . htmlspecialchars($user['id']) . "</td>";
                            echo "<td>" . htmlspecialchars($user['email']) . "</td>";
                            echo "<td>" . htmlspecialchars($user['pseudo']) . "</td>";
                            echo "<td>" . ($user['admin'] ? 'Oui' : 'Non') . "</td>";
                            echo "<td><input type='radio' id='user_".$user['id']."' name='selected_user' style='display:none'/></td></tr>";
                        }
                    ?>
                </table>
            </div>
            <div class="user-info">
                <h2>Informations de l'utilisateur sélectionné :</h2>
                <div class = "user-text">
                    <div class="user-idd">
                        <span id="user-details-id">Aucun utilisateur sélectionné.</span>
                        <input type="hidden" name="user-details-id" id="user-details-id-hidden" value="">
                    </div>
                    <label for="user-details-email">Email :</label>
                    <input type="text" id="user-details-email" name="user-details-email">
                    <label for="user-details-pseudo">Pseudo :</label>
                    <input type="text" id="user-details-pseudo" name="user-details-pseudo">
                </div>
                <label for="user-details-admin">Administrateur :</label>
                <select id="user-details-admin" name="user-details-admin">
                <option value="0">Non</option>
                <option value="1">Oui</option>
                </select>
                <br>
                <button type="button" onclick="goToContent();" disabled>Voir le contenu de l'utilisateur</button>
                <button type="submit" formaction="/user/update_user.php" disabled>Mettre à jour l'utilisateur</button>
                <button type="submit" id="deluser" formaction="/user/delete_user.php" onclick="return confirm('Voulez vous vraiment supprimer l\'utilisateur ?');" disabled>Supprimer l'utilisateur</button>
            </div>
        </div>
    </form>
    <form id="administration-cat" action="" method="post">
        <h1>Administration des catégories</h1>
        <div class ="new-cat">
            <h2>Ajouter une nouvelle catégorie :</h2>
            <input type="text" name="new-category-name" id="new-category-name" placeholder="Nom de la nouvelle catégorie" oninput="changeButtonStateForNewCategory();"/>
            <button type="submit" formaction="/admin/create_category.php" disabled>Ajouter la catégorie</button>
        </div>
        <h2>Modifier ou supprimer une catégorie :</h2>
        <div class="admin-container">
            <div class="cat-info">
                <p>Sélectionnez une catégorie pour <br>la modifier ou la supprimer :</p>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                    </tr>
                    <?php
                        $categories = get_all_categories();
                        foreach ($categories as $category) {;                
                            echo '<tr onclick="categoryRowClicked(this)">';
                            echo "<td>" . htmlspecialchars($category['id']) . "</td>";
                            echo "<td>" . htmlspecialchars($category['nom']) . "</td>";
                            echo "<td><input type='radio' name='selected_category' value='".htmlspecialchars($category['nom'])."'</td></tr>";
                        }
                    ?>
                </table>
            </div>
            <div class="category-actions">
                <input type="hidden" name="category-details-id" id="category-details-id-hidden" value="">
                <input type="text" name="category-details-name" id="category-details-name" placeholder="Nom de la catégorie sélectionnée">
                <button type="submit" formaction="/admin/update_category.php" disabled>Mettre à jour la catégorie sélectionnée</button>
                <button type="submit" formaction="/admin/delete_category.php" disabled onclick="return confirm('Voulez vous vraiment supprimer la catégorie sélectionnée ?');">Supprimer la catégorie sélectionnée</button>
            </div>
            
        </div>
    </form>
</div>
    <script>
        function highlightRow(row) {
            // Met en surbrillance la ligne sélectionnée case par case
            const cells = row.getElementsByTagName("td");
            for (let i = 0; i < cells.length-1; i++) {
                cells[i].style.backgroundColor = "#3a7ebd";
            }
        }

        function unhighlightRow(row) {
            const cells = row.getElementsByTagName("td");
            for (let i = 0; i < cells.length-1; i++) {
                cells[i].style.backgroundColor = ""; 
            }
        }

        function goToContent() {
            const userId = document.getElementById("user-details-id-hidden").value;
            if (userId) {
                window.location.href = "/admin/admin-contenu.php?user_id=" + encodeURIComponent(userId);
            }
        }
        function categoryRowClicked (row) {
            const radio = row.querySelector("td input[type=radio]");
            radio.checked = true;
            for (const sibling of row.parentElement.children) {
                if (sibling !== row) {
                    unhighlightRow(sibling);
                }
            }
            highlightRow(row);
            const categoryId = row.cells[0].innerText;
            const categoryName = row.cells[1].innerText;
            document.getElementById("category-details-id-hidden").value = categoryId;
            document.getElementById("category-details-name").value = categoryName;
            const buttons = document.querySelectorAll(".category-actions button");
            buttons.forEach(button => button.disabled = false);




        }
        function onRowClicked(row) {
            const radio = row.querySelector("td input[type=radio]");
            radio.checked = true;
            for (const sibling of row.parentElement.children) {
                if (sibling !== row) {
                    unhighlightRow(sibling);
                }
            }
            highlightRow(row);
            const userId = row.cells[0].innerText;
            const userEmail = row.cells[1].innerText;
            const userPseudo = row.cells[2].innerText;
            const userAdmin = row.cells[3].innerText;
            document.getElementById("user-details-id-hidden").value = userId;
            document.getElementById("user-details-id").innerText = "ID : " + userId;
            document.getElementById("user-details-email").value = userEmail;
            document.getElementById("user-details-pseudo").value = userPseudo;
            document.getElementById("user-details-admin").value = (userAdmin === "Oui") ? "1" : "0";
            const buttons = document.querySelectorAll("button");
            buttons.forEach(button => button.disabled = false);    
        }

        function changeButtonStateForNewCategory() {
            const newCategoryName = document.getElementById("new-category-name").value;
            const addCategoryButton = document.querySelector("button[formaction='create_category.php']");
            addCategoryButton.disabled = newCategoryName.trim() === "";
        }
    </script>
<?php 
    require_once "../util/footer.php";
?>

<style>
    .nav_link:nth-child(5) {
        background-color: #f3f7fc;
        border-color : #f3f7fc;
        color: #122c34;
    }
</style>