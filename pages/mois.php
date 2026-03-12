<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Nombre de jours</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<h1>Nombre de jours dans le mois</h1>

<div class="box">

<?php

$mois = 3;
$annee = 2000;

switch($mois){

case 4:
case 6:
case 9:
case 11:
echo "30 jours";
break;

case 2:

if($annee % 4 == 0){
echo "29 jours";
}else{
echo "28 jours";
}

break;

default:
echo "31 jours";

}

?>

</div>

<a href="../index.html">Retour à l'accueil</a>

</body>
</html>