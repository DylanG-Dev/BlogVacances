<header class="d-flex justify-content-center p-2">
    <h2>Ajouter un article pour le blog</h2>
</header>
<div class="col">
    <form method="post" enctype="multipart/form-data">

        <!-- Label/Input pour le titre de l'article -->
        <div class="row d-flex justify-content-center">
            <label for="title">Titre de l'article</label>
        </div>
        <div class="row d-flex justify-content-center">
            <input type="text" name="title">
        </div>

        <!-- Label/Input pour le contenu de l'article -->
        <div class="row d-flex justify-content-center">
            <label for="body">Contenu de l'article</label>
        </div>
        <div class="row d-flex justify-content-center">
            <textarea></textarea>
        </div>

        <!-- Label/Input pour l'image'de l'article -->
        <div class="row d-flex justify-content-center">
            <label for="image">Image de l'article</label>
        </div>
        <div class="row d-flex justify-content-center">
            <input type="file" name="image" accept="image/*">
        </div>

        <!-- Bouton d'envoi du formulaire -->
        <div class="row d-flex justify-content-center">
            <button type="submit" class="btn btn-primary">Envoyer</button>
            <button type="reset" class="btn btn-warning">Effacer</button>
        </div>
    </form>
</div>