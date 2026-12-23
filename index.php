<?php
require("config/db.php");
$sql="select t.date_operation , t.description , t.montabt,c.type, c.nom as categorie  from transactions t join categories c on t.id_categorie=c.id 
     ORDER BY t.date_transaction DESC, t.id DESC ";
$reponse= $pdo->query($sql);
$transactions=$reponse->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon budget</title>
</head>
<body>
    <h1>Mes transactions</h1>
    <p>
        <a href="ajouter_tansaction.php">+ Ajouter une transaction</a>
    </p>

    <?php if (empty($transactions)): ?>
        <p>Aucune transaction pour le moment.</p>
    <?php else: ?>
        <table border="1">
            <tr>
                <th>Date</th>
                <th>Description</th>
                <th>Catégorie</th>
                <th>Montant</th>
            </tr>
            <?php foreach ($transactions as $t): ?>
                <tr>
                    <td><?= htmlspecialchars($t['date_transaction']) ?></td>
                    <td><?= htmlspecialchars($t['description']) ?></td>
                    <td><?= htmlspecialchars($t['categorie']) ?></td>
                    <td>
                        <?= $t['type'] === 'depense' ? '-' : '+' ?>
                        <?= number_format((float)$t['montant'], 2, ',', ' ') ?> €
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>