<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Température de l'eau</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<h1>Température de l'eau</h1>

<?php

$eau = 70;

if($eau < 10){
$etat = "froide";
$icone = "❄️";
}

elseif($eau < 30){
$etat = "tiède";
$icone = "💧";
}

elseif($eau < 60){
$etat = "chaude";
$icone = "🔥";
}

else{
$etat = "en ébullition";
$icone = "💨";
}

?>

<div class="eau-container">

<div class="eau-box temp">
<?php echo $eau; ?> °C
</div>

<div class="eau-box icone">
<?php echo $icone; ?>
</div>

<div class="eau-box message">
L'eau est <?php echo $etat; ?>
</div>

</div>

<a href="../index.html" class="retour">Retour à l'accueil</a>

</body>
</html>