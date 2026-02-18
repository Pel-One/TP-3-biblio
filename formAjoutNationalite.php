<?php include 'header.php';

?>
      

<div class="container mt-5">
    <h2 class="pt-3 text-center">Ajout d'une nationalité</h2>
    <form action="valideAjoutNationalite.php" method="post" class="col-md-6 offset-md-3 border-primary p-3 rounded">
        <div class="form-group">
            <label for="libelle">Libellé de la nationalité :</label>
            <input type="text" class="form-control" id="libelle" placeholder="Entrez le libellé" name="libelle" required>
        </div>
        <div class="row">
            <div class="col"> <a href="ListeNationalite.php" class="btn btn-warning btn-blocks">Retour</a></div>
            <div class="col"><button type="submit" class="btn btn-success">Ajouter</button></div>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
