<?php include 'header.php';
include 'connexionPDO.php';
$num=$_GET['num'];

$req=$monPdo->prepare("DELETE FROM nationalite WHERE num=:num");
$req->bindParam(':num', $num);
$nb=$req->execute();


echo '<div class="container mt-5">';
echo '<div class="row">
    <div class="col mt-3">';

if($nb==1){
    echo '<div class="alert alert-success" role="alert">
    La nationalité a bien été supprimée
    </div>';
}else{
    echo '<div class="alert alert-danger" role="alert">
    La nationalité n\'a pas été supprimée
    </div>';
}
?>
    </div>
</div>

<a href="ListeNationalite.php" class="btn btn-primary">Retour à la liste des nationalités</a>
    </div>


<?php include 'footer.php'; ?>
