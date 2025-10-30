<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un contact</title>
    <link rel="stylesheet" href="../../css/styles.css">
</head>
<body>
    <div class="page-container form-page">
        <div class="content-card form-card">
            <h1 class="page-title">Ajouter un contact</h1>

            <?php if (!empty($error)): ?>
                <p class="error-message"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="POST" action="index.php?page=add" class="contact-form">
                <div class="form-group">
                    <label>Nom : <input type="text" name="nom" required></label>
                </div>
                <div class="form-group">
                    <label>Prénom : <input type="text" name="prenom"></label>
                </div>
                <div class="form-group">
                    <label>Email : <input type="email" name="email"></label>
                </div>
                <div class="form-group">
                    <label>Téléphone : <input type="text" name="telephone"></label>
                </div>
                <button type="submit" class="btn btn-primary">Ajouter</button>
            </form>

            <p class="back-link"><a href="index.php?page=home">Retour à la liste</a></p>
        </div>
    </div>
</body>
</html>