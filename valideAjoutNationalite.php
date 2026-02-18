<?php include 'header.php';
include 'connexionPDO.php';
$libelle=$_POST['libelle'];
$req=$monPdo->prepare("INSERT INTO nationalite(libelle) VALUES(:libelle)");
$req->bindParam(':libelle', $libelle);
$nb=$req->execute();
echo '<div class="container mt-5">';
echo '<div class="row">
    <div class="col mt-3">';

if($nb==1){
    echo '<div class="alert alert-success" role="alert">
    La nationalité a été ajoutée avec succès
    </div>';
}else{
    echo '<div class="alert alert-danger" role="alert">
    Erreur lors de l\'ajout de la nationalité
    </div>';
}
?>
    </div>
</div>

<a href="ListeNationalite.php" class="btn btn-primary">Retour à la liste des nationalités</a>
    </div>


<?php include 'footer.php'; ?>
