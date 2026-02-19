<?php include 'header.php';
include 'connexionPDO.php';
$action=$_GET['action'];
$num=$_POST['num'];
$libelle=$_POST['libelle'];

if($action=="Modifier"){
$req=$monPdo->prepare("UPDATE nationalite SET libelle=:libelle WHERE num=:num");
$req->bindParam(':num', $num);
$req->bindParam(':libelle', $libelle);
} else {
    $req=$monPdo->prepare("INSERT INTO nationalite(libelle) VALUES(:libelle)");
    $req->bindParam(':libelle', $libelle);
}
$nb=$req->execute();
$message = $action == "Modifier" ? "modifiée avec succès" : "ajoutée avec succès";

echo '<div class="container mt-5">';
echo '<div class="row">
    <div class="col mt-3">';

if($nb==1){
    echo '<div class="alert alert-success" role="alert">
    La nationalité a bien été '.$message.'
    </div>';
}else{
    echo '<div class="alert alert-danger" role="alert">
    La nationalité n\'a pas été '.$message.'
    </div>';
}
?>
    </div>
</div>

<a href="ListeNationalite.php" class="btn btn-primary">Retour à la liste des nationalités</a>
    </div>


<?php include 'footer.php'; ?>
