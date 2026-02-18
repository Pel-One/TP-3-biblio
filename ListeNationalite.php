<?php include 'header.php';
include 'connexionPDO.php';
$req=$monPdo->prepare("SELECT * FROM nationalite");
$req->setFetchMode(PDO::FETCH_OBJ);
$req->execute();
$lesNationalites=$req->fetchAll();
?>

<body>
      
  <main>
    <div class="container mt-5">

      <div class="row pt-3">
        <div class="col-9"><h2>Liste des nationalités</h2></div>
        <div class="col-3"><a href="formAjoutNationalite.php" class="btn btn-success">Crée une nationalité</a></div>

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
          <a href="formModifNationalite.php?num='.$nationalite->num.'" class="btn btn-primary"><i class="fas fa-pen"></i></a>
          <a href="supprimerNationalite.php?num='.$nationalite->num.'" class="btn btn-danger"><i class="fas fa-trash-alt"></i></a>
          </td>';
          echo '</tr>';
        }
      ?>
        <tr>
          <th scope="row">1</th>
          <td>Mark</td>
          <td>Otto</td>
          <td>@mdo</td>
        </tr>
      </tbody>
    </table>
    </div>

  </main>

  <?php include 'footer.php'; ?>
