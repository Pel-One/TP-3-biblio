<?php include 'header.php';
include 'connexionPDO.php';
$num=$_GET['num'];

$req=$monPdo->prepare("DELETE FROM nationalite WHERE num=:num");
$req->bindParam(':num', $num);
$req->execute();
$nb = $req->rowCount();

if($nb==1){
    $_SESSION['message'] = ["success" => "La nationalité a bien été supprimée"];
}else{
    $_SESSION['message'] = ["danger" => "La nationalité n'a pas été supprimée"];
}
header("Location: ListeNationalite.php");
exit();

?>
