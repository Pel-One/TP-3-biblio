<?php include 'header.php';
include 'connexionPDO.php';
$req=$monPdo->prepare("SELECT n.num, n.libelle, c.libelle FROM nationalite n, continent c WHERE n.numContinent = c.num");
$req->setFetchMode(PDO::FETCH_OBJ);
$req->execute();
$lesNationalites=$req->fetchAll();

if(!empty($_SESSION['message'])){
    $mesMessages = $_SESSION['message'];
    foreach($mesMessages as $key => $message){
      echo '<div class="container pt-5">
              <div class="alert alert-' . $key . ' alert-dismissible fade show" role="alert">'.$message.'
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            </div>';
    }
    $_SESSION['message'] = [];
}
?>

<body>
      
<div class="container mt-5">
  <div class="row pt-3">
    <div class="col-9"><h2>Liste des nationalités</h2></div>
    <div class="col-3"><a href="formNationalite.php?action=Ajouter" class="btn btn-success">Crée une nationalité</a></div>
</div>
<table class="table table-hover">
  <thead>
    <tr class="d-flex">
      <th scope="col" class=col-md-2>Numéro</th>
      <th scope="col" class=col-md-8>Libellé</th>
      <th scope="col" class=col-md-2>Actions</th>
    </tr>
  </thead>
  <tbody>
  <?php  
  foreach($lesNationalites as $nationalite){
      echo '<tr class="d-flex">';
      echo '<td class="col-md-2">'.$nationalite->num.'</td>';
      echo '<td class="col-md-8">'.$nationalite->libelle.'</td>';
      echo '<td class="col-md-2">
      <a href="formNationalite.php?action=Modifier&num='.$nationalite->num.'" class="btn btn-primary"><i class="fas fa-pen"></i></a>
      <a href="#modalSuppression" data-bs-toggle="modal" data-message="Êtes-vous sûr de vouloir supprimer ' . $nationalite->libelle . ' ?" data-suppression="supprimerNationalite.php?num='.$nationalite->num.'" class="btn btn-danger"><i class="fas fa-trash-alt"></i></a>
      </td>';
      echo '</tr>';
    }
  ?>
  </tbody>
</table>
</div>

<?php include 'footer.php'; ?>