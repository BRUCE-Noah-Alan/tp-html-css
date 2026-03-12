<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Table de 6</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<h1>Table de multiplication de 6</h1>

<div class="box">

<?php

$n = 6;

for($i = 1; $i <= 12; $i++){
    echo "$i × $n = ".($i * $n)."<br>";
}

?>

</div>

<a href="../index.html">Retour à l'accueil</a>

</body>
</html>