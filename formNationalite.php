<?php include 'header.php';
include 'connexionPDO.php';
$action = isset($_GET['action']) ? $_GET['action'] : 'Ajouter';
if($action=="Modifier"){
    include 'connexionPDO.php';
    $num=$_GET['num'];
    $req=$monPdo->prepare("SELECT * FROM nationalite WHERE num=:num");
    $req->setFetchMode(PDO::FETCH_OBJ);
    $req->bindParam(':num', $num);
    $req->execute();
    $laNationalite=$req->fetch();
}
?>
      

<div class="container mt-5">
    <h2 class="pt-3 text-center"><?php echo $action ?>une nationalité</h2>
    <form action="valideFormNationalite.php?action=<?php echo $action ?>" method="post" class="col-md-6 offset-md-3 border-primary p-3 rounded">
        <div class="form-group">
            <label for="libelle">Libellé de la nationalité :</label>
            <input type="text" class="form-control" id="libelle" placeholder="Entrez le libellé" name="libelle" value="<?php if($action=="Modifier") {echo $laNationalite->libelle; } ?>">
        </div>
        <input type="hidden" id="num" name="num" value="<?php if($action=="Modifier") {echo $laNationalite->num;} ?>">
        <div class="row">
            <div class="col"> <a href="ListeNationalite.php" class="btn btn-warning btn-blocks">Retour</a></div>
            <div class="col"><button type="submit" class="btn btn-success"> <?php echo $action ?></button></div>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>