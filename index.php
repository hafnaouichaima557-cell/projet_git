<?php
$nom=$_POST["Nom"];
$prenom=$_POST["prenom"];
$adrasse=$_adrasse["adrasse"];
require'connection.php';
$requete= "INSERT INTO personne(nom,prenom, adresse) VALUES('$Nom','$prenom','$adrasse') ";
$query=mysqli_query($con, $requete);
if(isset($query)){
    echo "<h1> engistrer</h1>";

}else{
    echo"<h1>  non engistrer</h1>";
}


?>