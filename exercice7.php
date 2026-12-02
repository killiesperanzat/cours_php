<?php

function getPriceWithVAT(float $price, float $vat): float
{
    return $price + ($price * $vat / 100);
}

$priceWithoutVAT = 1000;
$priceWithTax = getPriceWithVAT(1000, 20);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 7</title>
</head>
<body>

    <p>PC Portable Dell : <?= $priceWithoutVAT ?> euros HT soit <?= $priceWithTax ?> euros TTC</p>

</body>
</html>