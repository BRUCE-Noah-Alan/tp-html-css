<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Toutes les tables</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<h1>Toutes les tables</h1>

<div class="tables">

<?php

for($n = 1; $n <= 12; $n++){

echo "<div class='table'>";
echo "<h3>Table de $n</h3>";

for($i = 1; $i <= 12; $i++){
echo "$i × $n = ".($i * $n)."<br>";
}

echo "</div>";

}

?>

</div>

<a href="../index.html">Retour à l'accueil</a>

</body>
</html>
