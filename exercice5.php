<?php
$animes = [
    ["nom" => "Soul Eater", "auteur" => "Atsushi Ohkubo", "annee" => "2008"],
    ["nom" => "Black Lagoon", "auteur" => "Rei Hiroe", "annee" => "2006"],
    ["nom" => "Hellsing", "auteur" => "Kouta Hirano", "annee" => "2001"],
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 5</title>
</head>
<body>

    <?php foreach ($animes as $anime): ?>
        <p><?= $anime["nom"] ?> - <?= $anime["auteur"] ?> - <?= $anime["annee"] ?></p>
    <?php endforeach; ?>

</body>
</html>