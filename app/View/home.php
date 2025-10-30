<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des contacts</title>
    <link rel="stylesheet" href="../../css/styles.css">
    <script src="../../assets/assets.js"></script>

</head>
<body>
    <div class="page-container list-page">
        <div class="content-card">

            <h1 class="page-title">Liste des contacts</h1>
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                        </tr>
                    </thead>
                    <tbody>
                            <form method="GET" action="index.php">
                            <input type="hidden" name="page" value="home">
                            <input type="text" name="search" placeholder="Rechercher un contact" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                            <button type="submit">Rechercher</button>
                        </form>         
                        <?php if (!empty($contacts)): ?>
                            <?php foreach ($contacts as $c): ?>

                            </form>
                                <tr>
                                    <td class="col-id"><?= htmlspecialchars($c->getId()) ?></td>
                                    <td class="col-name"><?= htmlspecialchars($c->getNom()) ?></td>
                                    <td class="col-name"><?= htmlspecialchars($c->getPrenom()) ?></td>
                                    <td class="col-email"><?= htmlspecialchars($c->getEmail()) ?></td>
                                    <td class="col-phone"><?= htmlspecialchars($c->getTelephone()) ?></td>
                                    <td style="font-weight: bold" class="col-phone"><a href="index.php?page=view&id=<?= $c->getId() ?>">Voir</a></td>
                                    <td style="font-weight: bold" class="col-phone"><a href="index.php?page=edit&id=<?= $c->getId() ?>">Modifier</a></td>
                                    <td style="font-weight: bold" class="delete-link"><a href="index.php?page=delete&id=<?= $c->getId() ?>">Supprimer</a></td>
                                </tr>

                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="empty-message">Aucun contact trouvé</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <p class="back-link"><a href="index.php?page=add">ajouter Contact</a></p>

            </div>
        </div>
    </div>
</body>
</html>