<header class="d-flex justify-content-center p-2">
    <h2>Page de connexion</h2>
</header>
<div class="col">
    <form method="POST" action="homePage.php">

        <!-- Label/Input pour l'identifiant ou l'adresse email -->
        <div class="row d-flex justify-content-center">
            <label for="mail">Adresse email</label>
        </div>
        <div class="row d-flex justify-content-center">
            <input name="mail" type="text" required>
        </div>

        <!-- Label/Input pour le mot de passe -->
        <div class="row d-flex justify-content-center">
            <label for="password">Mot de passe</label>
        </div>
        <div class="row d-flex justify-content-center">
            <input name="password" type="password" required>
        </div>

        <!-- Bouton d'envoi du form -->
        <div class="row d-flex justify-content-center">
            <button type="submit" class="btn btn-primary">Envoyer</button>
            <button type="reset" class="btn btn-warning">Effacer</button>
        </div>

    </form>
</div>