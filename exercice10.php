<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Post</h1>
    <form action="" method="post">
        <p>
            <label for="prenom">Entrez votre prénom</label>
            <input type="text" name="prenom" id="prenom">
            <label for="nom">Entrez votre nom</label>
            <input type="text" name="nom" id="nom">
        </p>
        <input type="submit" value="Envoyer">
    </form>
    <?php if (isset($_POST["prenom"]) && isset($_POST["nom"])): ?>
    <?php endif; ?>
    <section>
        <h2>Afficher des données</h2>
        <p>Prénom : <?= htmlspecialchars ($_POST["prenom"]) ?></p>
        <p>Nom : <?= htmlspecialchars ($_POST["nom"]) ?></p>
    </section>
</body>
</html>