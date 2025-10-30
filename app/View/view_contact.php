<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails du contact</title>
</head>
<body>
    <h1>Détails du contact</h1>

    <p><strong>ID :</strong> <?= htmlspecialchars($contact->getId()) ?></p>
    <p><strong>Nom :</strong> <?= htmlspecialchars($contact->getNom()) ?></p>
    <p><strong>Prénom :</strong> <?= htmlspecialchars($contact->getPrenom()) ?></p>
    <p><strong>Email :</strong> <?= htmlspecialchars($contact->getEmail()) ?></p>
    <p><strong>Téléphone :</strong> <?= htmlspecialchars($contact->getTelephone()) ?></p>

    <p><a href="index.php?page=home">⬅ Retour à la liste</a></p>
</body>
</html>