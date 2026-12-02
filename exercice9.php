<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

        <?php
        if (isset($_GET["nom"])) {
            echo htmlspecialchars("Joyeux anniversaire {$_GET["nom"]}");
        } else {
            echo "Le paramètre nom n'est pas présent dans l'url";
        }
    ?>

</body>
</html>