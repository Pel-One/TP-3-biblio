<?php include 'header.php';
include 'connexionPDO.php';
$num=$_POST['num'];
$libelle=$_POST['libelle'];

$req=$monPdo->prepare("UPDATE nationalite SET libelle=:libelle WHERE num=:num");
$req->bindParam(':num', $num);
$req->bindParam(':libelle', $libelle);
$nb=$req->execute();

echo '<div class="container mt-5">';
echo '<div class="row">
    <div class="col mt-3">';

if($nb==1){
    echo '<div class="alert alert-success" role="alert">
    La nationalité a été modifiée avec succès
    </div>';
}else{
    echo '<div class="alert alert-danger" role="alert">
    Erreur lors de la modification de la nationalité
    </div>';
}
?>
    </div>
</div>

<a href="ListeNationalite.php" class="btn btn-primary">Retour à la liste des nationalités</a>
    </div>


<?php include 'footer.php'; ?>
