<?php
$villes = [
    ["name" => "Montpellier", "weather" => "Ensoleillé", "min_temp" => 4, "max_temp" => 26],
    ["name" => "Nice", "weather" => "Pluvieux", "min_temp" => 5, "max_temp" => 20],
    ["name" => "Lyon", "weather" => "Nuageux", "min_temp" => 8, "max_temp" => 16],
    ["name" => "Toulouse", "weather" => "Ensoleillé", "min_temp" => 7, "max_temp" => 26],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Météo du jour</h1>
    <form action="" method="post">
        <label for="ville">Choisir une ville :</label>
        <select name="ville" id="ville">             
            <?php foreach ($villes as $index => $ville): ?>
            <option value="<?= $index ?>"><?=$ville["name"] ?> </option>
            <?php endforeach ?>
        </select>
       <input type="submit" value="Voir la météo">
    </form>

     <?php if (isset($_POST["ville"])): ?>
    <section>
    <?php
        $indexVille = $_POST["ville"];
        $ville = $villes[$indexVille];
    ?>
        <h2><?= $ville["name"] ?></h2>
        <p>Temps : <?= $ville["weather"] ?></p>
        <p>Température mini : <?= $ville["min_temp"] ?>° /  Température maxi : <?= $ville["max_temp"] ?>°</p>
    </section>
        <?php endif; ?>
</body>
</html>