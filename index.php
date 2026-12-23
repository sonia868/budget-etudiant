<?php
require 'config/db.php';

$stmt = $pdo->query(
    'SELECT t.date_operation, t.description, t.montant, c.type, c.nom AS categorie
     FROM transactions t
     JOIN categories c ON c.id = t.id_categorie
     ORDER BY t.date_operation DESC, t.id DESC'
);
$transactions = $stmt->fetchAll();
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
        <a href="ajouter_transaction.php">+ Ajouter une transaction</a>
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
                    <td><?= htmlspecialchars($t['date_operation']) ?></td>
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
    <p><a href="totaux.php">Voir les totaux</a></p>
</body>
</html>