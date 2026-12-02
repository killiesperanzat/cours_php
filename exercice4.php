<?php
$user = [
    "first_name" => "John",
    "last_name" => "MacTavish",
    "email" => "johnny@gmail.com"
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 4</title>
</head>
<body>

    <h1><?= $user["first_name"]?> <?= $user["last_name"]; ?></h1>
    <p><?= $user["email"]; ?></p>

</body>
</html>