<?php

function calculateArea(float $longueur, float $largeur): float
{
    return $longueur * $largeur;
}

$chambre = calculateArea(3, 3);
$salon = calculateArea(5, 4);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 6</title>
</head>
<body>

    <p>Chambre : <?= $chambre ?> m²</p>
    <p>Salon : <?= $salon ?> m²</p>

</body>
</html>