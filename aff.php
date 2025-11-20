<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>DATA</h1> <hr>
    <?php
    require'connexion.php';
    $requete="SELECT * from personne";
    $query=mysqli_query($con,$requete);
    while($rows=mysqli_fetch_assoc($query)){ 
       echo"<tr>" ;
       echo "<td>".$rows['Nom']."</td>";
        echo "<td> ".$rows['prenom']."</td>";
         echo "<td>".$rows['adrasse']." </td>";
       echo"</tr>";
    }
    ?>
</body>
</html>